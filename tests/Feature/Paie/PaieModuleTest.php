<?php

namespace Tests\Feature\Paie;

use App\Domain\Paie\Models\BulletinPaie;
use App\Domain\Paie\Models\CloturePaie;
use App\Domain\Paie\Models\PaiementSalaire;
use App\Domain\RH\Models\Employe;
use App\Domain\Tresorerie\Models\FinancialAccount;
use App\Http\Livewire\Paie\BulletinPaieList;
use App\Http\Livewire\Paie\PaieDashboard;
use App\Http\Livewire\Paie\PaiementSalaireForm;
use App\Models\User;
use App\Services\PayrollService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Livewire\Livewire;
use Tests\TestCase;

class PaieModuleTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        if (config('database.default') !== 'mysql') {
            $this->markTestSkipped('Nécessite la base MySQL de développement (données seedées).');
        }
    }

    private function admin(): User
    {
        return User::whereHas('roles', fn ($q) => $q->where('name', 'SUPER_ADMIN'))->firstOrFail();
    }

    public function test_pages_paie_chargees_et_module_rubrique_supprime(): void
    {
        $this->actingAs($this->admin());

        foreach (['paie/dashboard', 'paie/bulletins', 'paie/primes', 'paie/clotures'] as $url) {
            $this->get($url)->assertOk();
        }

        $this->get('/paie/rubriques')->assertNotFound();
        $this->get('/paie/paiements')->assertNotFound();

        $this->assertDatabaseMissing('permissions', ['name' => 'paie.rubrique.lister']);
        $this->assertDatabaseMissing('permissions', ['name' => 'paie.rubrique.creer']);
    }

    public function test_dashboard_paie_affiche_les_indicateurs(): void
    {
        $component = Livewire::actingAs($this->admin())
            ->test(PaieDashboard::class)
            ->assertViewIs('livewire.paie.paie-dashboard');

        $kpis = $component->get('kpis');
        $this->assertArrayHasKey('masse_mensuelle', $kpis);
        $this->assertArrayHasKey('net_mensuel', $kpis);
        $this->assertArrayHasKey('effectifs', $kpis);

        $this->assertArrayHasKey('labels', $component->get('evolutionDonnees'));
        $this->assertArrayHasKey('labels', $component->get('paiementStatutDonnees'));
    }

    public function test_validation_et_paiement_du_bulletin_calcule(): void
    {
        $admin = $this->admin();

        $bulletin = BulletinPaie::create([
            'employe_id' => 1,
            'periode' => now()->format('Y-m'),
            'salaire_brut' => 600.00,
            'total_gains' => 600.00,
            'total_deductions' => 100.00,
            'charges_patronales' => 90.00,
            'salaire_net' => 500.00,
            'statut' => 'CALCULE',
        ]);

        Livewire::actingAs($admin)
            ->test(BulletinPaieList::class)
            ->call('valider', $bulletin->id)
            ->assertDispatched('notify', type: 'success');

        $this->assertSame('VALIDE', $bulletin->fresh()->statut);

        $compte = FinancialAccount::findOrFail(1);
        $mode = $compte->estCaisse() ? 'ESPECES' : 'BANQUE';

        Livewire::actingAs($admin)
            ->test(PaiementSalaireForm::class)
            ->call('openCreate', $bulletin->id)
            ->assertSet('bulletin_id', $bulletin->id)
            ->set('date_paiement', now()->toDateString())
            ->set('mode_paiement', $mode)
            ->set('financial_account_id', 1)
            ->set('statut', 'EFFECTUE')
            ->call('save')
            ->assertSet('showConfirmDialog', true)
            ->call('confirmAction')
            ->assertDispatched('paiement-salaire-saved');

        $paiement = PaiementSalaire::where('bulletin_id', $bulletin->id)->firstOrFail();
        $this->assertSame('EFFECTUE', $paiement->statut);
        $this->assertSame('PAYE', $bulletin->fresh()->statut);
        $this->assertNotNull($paiement->reference);

        $this->assertDatabaseHas('financial_postings', [
            'module' => 'PAIE',
            'action' => 'PAIE_PERIODE',
            'source_type' => 'payroll',
            'source_id' => $paiement->id,
        ]);
    }

    public function test_validation_bulletin_paye_est_refusee(): void
    {
        $admin = $this->admin();

        $bulletin = BulletinPaie::create([
            'employe_id' => 1,
            'periode' => now()->format('Y-m'),
            'salaire_brut' => 600.00,
            'salaire_net' => 500.00,
            'statut' => 'PAYE',
        ]);

        Livewire::actingAs($admin)
            ->test(BulletinPaieList::class)
            ->call('valider', $bulletin->id)
            ->assertDispatched('notify', type: 'error');

        $this->assertSame('PAYE', $bulletin->fresh()->statut);
    }

    public function test_periode_cloturee_bloque_le_calcul_dun_bulletin(): void
    {
        $admin = $this->admin();
        $periode = now()->subMonth()->format('Y-m');

        CloturePaie::create([
            'periode' => $periode,
            'statut' => 'CLOTURE',
            'cloture_par' => $admin->id,
        ]);

        $employe = Employe::findOrFail(1);

        $bulletin = app(PayrollService::class)->enregistrerBulletin($employe, $periode);

        $this->assertNull($bulletin);
        $this->assertDatabaseMissing('bulletins_paie', [
            'employe_id' => $employe->id,
            'periode' => $periode,
        ]);
    }

    public function test_paiement_bulletin_non_valide_est_refuse(): void
    {
        $admin = $this->admin();

        $bulletin = BulletinPaie::create([
            'employe_id' => 1,
            'periode' => now()->format('Y-m'),
            'salaire_brut' => 600.00,
            'salaire_net' => 500.00,
            'statut' => 'CALCULE',
        ]);

        Livewire::actingAs($admin)
            ->test(BulletinPaieList::class)
            ->call('payer', $bulletin->id)
            ->assertDispatched('notify', type: 'error');

        Livewire::actingAs($admin)
            ->test(PaiementSalaireForm::class)
            ->call('openCreate', $bulletin->id)
            ->assertDispatched('notify', type: 'error');

        $this->assertDatabaseCount('paiements_salaires', 0);

        // Contournement de l'interface : le garde-fou serveur reste actif.
        Livewire::actingAs($admin)
            ->test(PaiementSalaireForm::class)
            ->set('bulletin_id', $bulletin->id)
            ->set('date_paiement', now()->toDateString())
            ->set('mode_paiement', 'ESPECES')
            ->set('financial_account_id', 1)
            ->set('statut', 'EFFECTUE')
            ->call('executerSave')
            ->assertDispatched('notify', type: 'error');

        $this->assertDatabaseCount('paiements_salaires', 0);
    }

    public function test_double_paiement_est_refuse(): void
    {
        $admin = $this->admin();

        $bulletin = BulletinPaie::create([
            'employe_id' => 1,
            'periode' => now()->format('Y-m'),
            'salaire_brut' => 600.00,
            'salaire_net' => 500.00,
            'statut' => 'VALIDE',
        ]);

        $compte = FinancialAccount::findOrFail(1);
        $mode = $compte->estCaisse() ? 'ESPECES' : 'BANQUE';

        Livewire::actingAs($admin)
            ->test(PaiementSalaireForm::class)
            ->call('openCreate', $bulletin->id)
            ->set('date_paiement', now()->toDateString())
            ->set('mode_paiement', $mode)
            ->set('financial_account_id', 1)
            ->set('statut', 'EFFECTUE')
            ->call('save')
            ->assertSet('showConfirmDialog', true)
            ->call('confirmAction')
            ->assertDispatched('paiement-salaire-saved');

        $this->assertSame('PAYE', $bulletin->fresh()->statut);
        $this->assertSame(1, PaiementSalaire::where('bulletin_id', $bulletin->id)->count());

        // Deuxième tentative via l'interface.
        Livewire::actingAs($admin)
            ->test(PaiementSalaireForm::class)
            ->call('openCreate', $bulletin->id)
            ->assertDispatched('notify', type: 'error');

        // Deuxième tentative serveur (contournement) : refusée et inchangée.
        Livewire::actingAs($admin)
            ->test(PaiementSalaireForm::class)
            ->set('bulletin_id', $bulletin->id)
            ->set('date_paiement', now()->toDateString())
            ->set('mode_paiement', $mode)
            ->set('financial_account_id', 1)
            ->set('statut', 'EFFECTUE')
            ->call('executerSave')
            ->assertDispatched('notify', type: 'error');

        $this->assertSame(1, PaiementSalaire::where('bulletin_id', $bulletin->id)->count());
    }

    public function test_solde_insuffisant_bloque_le_paiement(): void
    {
        $admin = $this->admin();

        $compte = FinancialAccount::create([
            'nom' => 'Caisse solde faible',
            'type' => 'CASH',
            'statut' => 'ACTIVE',
            'solde_actuel' => 50.00,
            'solde_minimum' => 0,
        ]);

        $bulletin = BulletinPaie::create([
            'employe_id' => 1,
            'periode' => now()->format('Y-m'),
            'salaire_brut' => 600.00,
            'salaire_net' => 500.00,
            'statut' => 'VALIDE',
        ]);

        Livewire::actingAs($admin)
            ->test(PaiementSalaireForm::class)
            ->call('openCreate', $bulletin->id)
            ->set('date_paiement', now()->toDateString())
            ->set('mode_paiement', 'ESPECES')
            ->set('financial_account_id', $compte->id)
            ->set('statut', 'EFFECTUE')
            ->call('save')
            ->assertDispatched('notify', type: 'error');

        $this->assertDatabaseCount('paiements_salaires', 0);

        // Re-vérification serveur (anti TOCTOU) : contournement de save().
        Livewire::actingAs($admin)
            ->test(PaiementSalaireForm::class)
            ->set('bulletin_id', $bulletin->id)
            ->set('date_paiement', now()->toDateString())
            ->set('mode_paiement', 'ESPECES')
            ->set('financial_account_id', $compte->id)
            ->set('statut', 'EFFECTUE')
            ->call('executerSave')
            ->assertDispatched('notify', type: 'error');

        $this->assertDatabaseCount('paiements_salaires', 0);
    }

    public function test_exports_paie_disponibles(): void
    {
        $admin = $this->admin();

        $bulletin = BulletinPaie::create([
            'employe_id' => 2,
            'periode' => now()->format('Y-m'),
            'salaire_brut' => 600.00,
            'salaire_net' => 500.00,
            'statut' => 'VALIDE',
        ]);

        $this->actingAs($admin);

        $this->get('/paie/export/bulletins/pdf')->assertOk();
        $this->get('/paie/export/bulletins/excel')->assertOk();
        $this->get('/paie/export/paiements/pdf')->assertOk();
        $this->get('/paie/export/paiements/excel')->assertOk();
        $this->get('/paie/export/bulletin/'.$bulletin->id.'/pdf')->assertOk();
    }

    public function test_export_refuse_sans_permission_paie_export(): void
    {
        $employe = User::whereHas('roles', fn ($q) => $q->where('name', 'EMPLOYE'))->firstOrFail();

        $this->actingAs($employe)
            ->get('/paie/export/bulletins/pdf')
            ->assertForbidden();
    }
}
