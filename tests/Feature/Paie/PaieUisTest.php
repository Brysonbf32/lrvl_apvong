<?php

namespace Tests\Feature\Paie;

use App\Domain\Paie\Models\AvancePret;
use App\Domain\Paie\Models\BulletinPaie;
use App\Domain\Paie\Models\ParametrePaie;
use App\Domain\Paie\Models\PeriodePaie;
use App\Domain\RH\Models\Contrat;
use App\Domain\RH\Models\Employe;
use App\Domain\RH\Models\EmployeRepartition;
use App\Domain\Tresorerie\Models\Financement;
use App\Domain\Tresorerie\Models\FinancialAccount;
use App\Http\Livewire\Paie\AvancePretForm;
use App\Http\Livewire\Paie\AvancePretList;
use App\Http\Livewire\Paie\BulletinPaieList;
use App\Http\Livewire\Paie\ParametrePaieList;
use App\Http\Livewire\Paie\PeriodePaieForm;
use App\Http\Livewire\Paie\PeriodePaieList;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Tests\TestCase;

class PaieUisTest extends TestCase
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

    private function periode(): string
    {
        return Carbon::create(2031, rand(1, 12), 1)->format('Y-m');
    }

    private function creerPeriode(string $statut = 'BROUILLON', ?string $mois = null): PeriodePaie
    {
        $mois = $mois ?: $this->periode();
        [$annee, $moisNum] = explode('-', $mois);

        return PeriodePaie::create([
            'periode' => $mois,
            'libelle' => 'Période UI test',
            'date_debut' => $annee.'-'.$moisNum.'-01',
            'date_fin' => $annee.'-'.$moisNum.'-28',
            'statut' => $statut,
            'cree_par' => $this->admin()->id,
        ]);
    }

    private function employe(): Employe
    {
        return Employe::create([
            'nom' => 'Ui'.Str::upper(Str::random(4)),
            'prenom' => 'Pr'.Str::random(3),
            'date_embauche' => now()->subYears(3)->toDateString(),
            'statut' => 'ACTIF',
            'mode_paiement' => 'BANQUE',
            'compte_financier_id' => FinancialAccount::where('statut', 'ACTIVE')->value('id'),
            'banque' => 'Banque Test',
            'numero_compte' => '0000'.Str::random(6),
        ]);
    }

    private function contrat(Employe $employe): Contrat
    {
        return Contrat::create([
            'employe_id' => $employe->id,
            'type_contrat' => 'CDI',
            'date_debut' => $employe->date_embauche,
            'salaire' => 2600,
            'statut' => 'ACTIF',
        ]);
    }

    private function repartition(Employe $employe): void
    {
        EmployeRepartition::create([
            'employe_id' => $employe->id,
            'financement_id' => Financement::where('statut', 'ACTIF')->firstOrFail()->id,
            'pourcentage' => 100.00,
            'date_debut' => now()->startOfYear()->toDateString(),
            'cree_par' => $this->admin()->id,
        ]);
    }

    public function test_creation_periode_interface(): void
    {
        $this->actingAs($this->admin());

        $mois = $this->periode();

        Livewire::test(PeriodePaieForm::class)
            ->dispatch('openCreatePeriodePaie')
            ->assertSet('showModal', true)
            ->set('periode', $mois)
            ->call('save')
            ->assertDispatched('periode-paie-saved')
            ->assertSet('showModal', false);

        $this->assertDatabaseHas('periodes_paie', [
            'periode' => $mois,
            'statut' => 'BROUILLON',
        ]);
    }

    public function test_generation_periode_interface(): void
    {
        $this->actingAs($this->admin());

        $employe = $this->employe();
        $this->contrat($employe);
        $this->repartition($employe);
        $periode = $this->creerPeriode();

        Livewire::test(PeriodePaieList::class)
            ->call('generer', $periode->id)
            ->assertDispatched('notify');

        $this->assertSame('CALCULEE', $periode->fresh()->statut);
        $this->assertDatabaseHas('bulletins_paie', [
            'periode_paie_id' => $periode->id,
            'employe_id' => $employe->id,
        ]);
    }

    public function test_transition_verifiee_bloquee_si_anomalies(): void
    {
        $this->actingAs($this->admin());

        $employe = $this->employe();
        $this->contrat($employe);
        $periode = $this->creerPeriode();

        Livewire::test(PeriodePaieList::class)
            ->call('generer', $periode->id)
            ->call('transitionner', $periode->id, 'VERIFIEE')
            ->assertDispatched('notify');

        $this->assertSame('CALCULEE', $periode->fresh()->statut);
    }

    public function test_transition_payee_bloquee_si_bulletins_non_payes(): void
    {
        $this->actingAs($this->admin());

        $employe = $this->employe();
        $this->contrat($employe);
        $this->repartition($employe);
        $periode = $this->creerPeriode();

        $list = Livewire::test(PeriodePaieList::class)
            ->call('generer', $periode->id);

        foreach (['VERIFIEE', 'VALIDEE', 'APPROUVEE'] as $statut) {
            $list->call('transitionner', $periode->id, $statut);
        }

        $list->call('transitionner', $periode->id, 'PAYEE')
            ->assertDispatched('notify');

        $this->assertSame('APPROUVEE', $periode->fresh()->statut);
    }

    public function test_suppression_periode_seulement_brouillon(): void
    {
        $this->actingAs($this->admin());

        $brouillon = $this->creerPeriode('BROUILLON', '2031-05');
        $calculee = $this->creerPeriode('CALCULEE', '2031-06');

        Livewire::test(PeriodePaieList::class)
            ->call('supprimer', $calculee->id)
            ->assertDispatched('notify');

        $this->assertDatabaseHas('periodes_paie', ['id' => $calculee->id]);

        Livewire::test(PeriodePaieList::class)
            ->call('supprimer', $brouillon->id)
            ->assertDispatched('notify');

        $this->assertDatabaseMissing('periodes_paie', ['id' => $brouillon->id]);
    }

    public function test_validation_bulletin_bloquee_si_anomalie_bloquante(): void
    {
        $this->actingAs($this->admin());

        $employe = $this->employe();
        $this->contrat($employe);
        $periode = $this->creerPeriode();

        Livewire::test(PeriodePaieList::class)
            ->call('generer', $periode->id);

        $bulletin = BulletinPaie::where('periode_paie_id', $periode->id)->firstOrFail();

        $this->assertTrue(app(\App\Services\PayrollService::class)->aAnomaliesBloquantes($bulletin->anomalies ?? []));

        Livewire::test(BulletinPaieList::class)
            ->call('valider', $bulletin->id)
            ->assertDispatched('notify');

        $this->assertSame('CALCULE', $bulletin->fresh()->statut);
    }

    public function test_detail_bulletin_ouvre_modal(): void
    {
        $this->actingAs($this->admin());

        $employe = $this->employe();
        $this->contrat($employe);
        $this->repartition($employe);
        $periode = $this->creerPeriode();

        Livewire::test(PeriodePaieList::class)
            ->call('generer', $periode->id);

        $bulletin = BulletinPaie::where('periode_paie_id', $periode->id)->firstOrFail();

        Livewire::test(BulletinPaieList::class)
            ->call('voir', $bulletin->id)
            ->assertSet('detailId', $bulletin->id)
            ->assertSee('Répartition par financement')
            ->assertSee('Rubriques')
            ->assertSee('Anomalies');

        Livewire::test(BulletinPaieList::class)
            ->call('fermerDetail')
            ->assertSet('detailId', null);
    }

    public function test_parametre_sauver_numérique(): void
    {
        $this->actingAs($this->admin());

        $parametre = ParametrePaie::create([
            'cle' => 'taux_ui_'.Str::random(4),
            'libelle' => 'Taux UI',
            'valeur' => '0.10',
            'type' => 'number',
        ]);

        Livewire::test(ParametrePaieList::class)
            ->call('sauver', $parametre->id, '0.18')
            ->assertDispatched('notify');

        $this->assertSame('0.18', $parametre->fresh()->valeur);
    }

    public function test_parametre_numérique_refuse_alpha(): void
    {
        $this->actingAs($this->admin());

        $parametre = ParametrePaie::create([
            'cle' => 'taux_ui_'.Str::random(4),
            'libelle' => 'Taux UI',
            'valeur' => '0.10',
            'type' => 'number',
        ]);

        Livewire::test(ParametrePaieList::class)
            ->call('sauver', $parametre->id, 'abc')
            ->assertDispatched('notify');

        $this->assertSame('0.10', $parametre->fresh()->valeur);
    }

    public function test_avance_creation_interface_calcule_echeance(): void
    {
        $this->actingAs($this->admin());

        $employe = $this->employe();

        Livewire::test(AvancePretForm::class)
            ->dispatch('openCreateAvancePret')
            ->set('employe_id', (string) $employe->id)
            ->set('type', 'PRET')
            ->set('montant', '1000')
            ->set('motif', 'Prêt test UI')
            ->set('date_debut_retenue', now()->startOfMonth()->toDateString())
            ->set('nb_echeances', '10')
            ->call('save')
            ->assertDispatched('avance-pret-saved');

        $this->assertDatabaseHas('avances_prets', [
            'employe_id' => $employe->id,
            'type' => 'PRET',
            'montant' => 1000.0,
            'echeance_montant' => 100.0,
            'statut' => 'EN_ATTENTE',
        ]);
    }

    public function test_avance_valider_refuser_solde_supprimer(): void
    {
        $this->actingAs($this->admin());

        $employe = $this->employe();

        $supprimable = AvancePret::create([
            'employe_id' => $employe->id,
            'type' => 'AVANCE',
            'montant' => 300.00,
            'solde_restant' => 300.00,
            'motif' => 'Avance à supprimer',
            'date_demande' => now()->toDateString(),
            'date_debut_retenue' => now()->startOfMonth()->toDateString(),
            'nb_echeances' => 3,
            'echeance_montant' => 100.00,
            'statut' => 'EN_ATTENTE',
            'cree_par' => $this->admin()->id,
        ]);

        Livewire::test(AvancePretList::class)
            ->call('supprimer', $supprimable->id)
            ->assertDispatched('notify');

        $this->assertDatabaseMissing('avances_prets', ['id' => $supprimable->id]);

        $avance = AvancePret::create([
            'employe_id' => $employe->id,
            'type' => 'AVANCE',
            'montant' => 500.00,
            'solde_restant' => 500.00,
            'motif' => 'Avance test UI',
            'date_demande' => now()->toDateString(),
            'date_debut_retenue' => now()->startOfMonth()->toDateString(),
            'nb_echeances' => 5,
            'echeance_montant' => 100.00,
            'statut' => 'EN_ATTENTE',
            'cree_par' => $this->admin()->id,
        ]);

        Livewire::test(AvancePretList::class)
            ->call('valider', $avance->id)
            ->assertDispatched('notify');

        $valide = $avance->fresh();
        $this->assertSame('VALIDE', $valide->statut);
        $this->assertSame(500.0, (float) $valide->solde_restant);
        $this->assertSame($this->admin()->id, $valide->valide_par);

        Livewire::test(AvancePretList::class)
            ->call('supprimer', $avance->id)
            ->assertDispatched('notify');

        $this->assertDatabaseHas('avances_prets', ['id' => $avance->id]);

        Livewire::test(AvancePretList::class)
            ->call('solde', $avance->id)
            ->assertDispatched('notify');

        $solde = $avance->fresh();
        $this->assertSame('SOLDE', $solde->statut);
        $this->assertSame(0.0, (float) $solde->solde_restant);

        $refusee = AvancePret::create([
            'employe_id' => $employe->id,
            'type' => 'AVANCE',
            'montant' => 200.00,
            'solde_restant' => 200.00,
            'motif' => 'Avance à refuser',
            'date_demande' => now()->toDateString(),
            'date_debut_retenue' => now()->startOfMonth()->toDateString(),
            'nb_echeances' => 2,
            'echeance_montant' => 100.00,
            'statut' => 'EN_ATTENTE',
            'cree_par' => $this->admin()->id,
        ]);

        Livewire::test(AvancePretList::class)
            ->call('refuser', $refusee->id)
            ->assertDispatched('notify');

        $this->assertSame('REFUSE', $refusee->fresh()->statut);
    }
}
