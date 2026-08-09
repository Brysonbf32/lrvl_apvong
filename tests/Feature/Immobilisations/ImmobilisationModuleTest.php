<?php

namespace Tests\Feature\Immobilisations;

use App\Domain\Core\Models\FinancialPosting;
use App\Domain\Immobilisations\Models\Amortissement;
use App\Domain\Immobilisations\Models\Cession;
use App\Domain\Immobilisations\Models\Immobilisation;
use App\Domain\Immobilisations\Models\Maintenance;
use App\Domain\RH\Models\Departement;
use App\Domain\RH\Models\Employe;
use App\Http\Livewire\Immobilisations\AffectationForm;
use App\Http\Livewire\Immobilisations\AmortissementList;
use App\Http\Livewire\Immobilisations\CessionForm;
use App\Http\Livewire\Immobilisations\CessionList;
use App\Http\Livewire\Immobilisations\ImmobilisationDashboard;
use App\Http\Livewire\Immobilisations\ImmobilisationDetail;
use App\Http\Livewire\Immobilisations\ImmobilisationForm;
use App\Http\Livewire\Immobilisations\ImmobilisationList;
use App\Http\Livewire\Immobilisations\MaintenanceList;
use App\Http\Livewire\Immobilisations\ReparationForm;
use App\Models\User;
use App\Services\DepreciationService;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Artisan;
use Livewire\Livewire;
use Tests\TestCase;

class ImmobilisationModuleTest extends TestCase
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

    private function creerImmo(array $extra = []): Immobilisation
    {
        $immo = Immobilisation::create(array_merge([
            'code_qr' => 'IMM-TEST-'.uniqid(),
            'designation' => 'Ordinateur portable test',
            'categorie_id' => 1,
            'date_acquisition' => '2026-01-15',
            'valeur_acquisition' => 1200.00,
            'valeur_residuelle' => 100.00,
            'duree_utilisation_annees' => 4,
            'statut' => 'EN_SERVICE',
        ], $extra));

        app(DepreciationService::class)->genererCalendrier($immo->fresh());

        return $immo;
    }

    public function test_creation_generates_code_calendrier_historique_et_audit(): void
    {
        Livewire::actingAs($this->admin())
            ->test(ImmobilisationForm::class)
            ->call('openCreate')
            ->assertSet('code_qr', 'IMM-2026-000001')
            ->set('designation', 'Scanner A3 logistique')
            ->set('categorie_id', 2)
            ->set('date_acquisition', '2026-07-01')
            ->set('duree_utilisation_annees', '4')
            ->set('valeur_acquisition', '800.00')
            ->set('valeur_residuelle', '80.00')
            ->set('fournisseur', 'Fournitures SA')
            ->set('financial_account_id', 2)
            ->call('save')
            ->assertSet('showConfirmDialog', true)
            ->call('confirmAction')
            ->assertDispatched('immobilisation-saved');

        $immo = Immobilisation::where('designation', 'Scanner A3 logistique')->firstOrFail();
        $this->assertSame('IMM-2026-000001', $immo->code_qr);
        $this->assertCount(48, $immo->amortissements);
        $this->assertSame(800.0, (float) $immo->valeur_acquisition);

        $this->assertDatabaseHas('immobilisation_historique', [
            'immobilisation_id' => $immo->id,
            'action' => 'ACQUISITION',
        ]);
        $this->assertDatabaseHas('audit_trail', [
            'table_cible' => 'immobilisations',
            'enregistrement_id' => $immo->id,
        ]);
    }

    public function test_departement_remplit_automatiquement_le_chef(): void
    {
        Departement::where('id', 1)->update(['responsable_id' => 5]);

        Livewire::actingAs($this->admin())
            ->test(ImmobilisationForm::class)
            ->call('openCreate')
            ->set('departement_id', '1')
            ->assertSet('chef_departement_id', '5');
    }

    public function test_solde_insuffisant_bloque_l_acquisition(): void
    {
        $test = Livewire::actingAs($this->admin())
            ->test(ImmobilisationForm::class)
            ->call('openCreate');

        $test->set('financial_account_id', 2)
            ->set('valeur_acquisition', '99000.00');
        $this->assertTrue((bool) $test->instance()->soldeAchatInsuffisant);

        $test->set('valeur_acquisition', '100.00');
        $this->assertFalse((bool) $test->instance()->soldeAchatInsuffisant);
    }

    public function test_affectation_enregistre_affectation_et_historique(): void
    {
        $immo = $this->creerImmo();

        Livewire::actingAs($this->admin())
            ->test(AffectationForm::class)
            ->call('open', $immo->id)
            ->assertSet('departement_id', (string) ($immo->departement_id ?? ''))
            ->set('departement_id', '1')
            ->set('employe_id', '3')
            ->set('localisation', 'Bureau des achats')
            ->set('date_affectation', '2026-07-10')
            ->set('motif', 'Service logistique')
            ->call('save')
            ->assertDispatched('immobilisation-refresh');

        $this->assertDatabaseHas('immobilisation_affectations', [
            'immobilisation_id' => $immo->id,
            'departement_id' => 1,
            'employe_id' => 3,
        ]);
        $this->assertDatabaseHas('immobilisations', [
            'id' => $immo->id,
            'departement_id' => 1,
            'employe_affecte_id' => 3,
        ]);
        $this->assertDatabaseHas('immobilisation_historique', [
            'immobilisation_id' => $immo->id,
            'action' => 'AFFECTATION',
        ]);
    }

    public function test_reparation_passe_le_materiel_en_reparation(): void
    {
        $immo = $this->creerImmo();

        Livewire::actingAs($this->admin())
            ->test(ReparationForm::class)
            ->call('open', $immo->id)
            ->set('motif', 'Écran fissuré')
            ->set('date_maintenance', '2026-08-01')
            ->set('cout_estime', '150.00')
            ->set('prestataire', 'Atelier Nicaise')
            ->call('save')
            ->assertDispatched('immobilisation-refresh');

        $this->assertDatabaseHas('maintenances', [
            'immobilisation_id' => $immo->id,
            'type_maintenance' => 'REPARATION',
            'statut' => 'EN_COURS',
        ]);
        $this->assertDatabaseHas('immobilisations', ['id' => $immo->id, 'statut' => 'EN_REPARATION']);
        $this->assertDatabaseHas('immobilisation_historique', [
            'immobilisation_id' => $immo->id,
            'action' => 'REPARATION',
        ]);
    }

    public function test_fiche_detail_calcul_et_cloture_de_reparation(): void
    {
        $immo = $this->creerImmo();

        $detail = Livewire::actingAs($this->admin())
            ->test(ImmobilisationDetail::class, ['immobilisation' => $immo])
            ->assertOk()
            ->assertSet('onglet', 'resume');
        $this->assertGreaterThan(0, (float) $detail->instance()->calcul['vnc']);
        $this->assertFalse((bool) $detail->instance()->alerteCoutExcede);

        $maintenance = Maintenance::create([
            'immobilisation_id' => $immo->id,
            'type_maintenance' => 'REPARATION',
            'motif' => 'Panne écran',
            'date_maintenance' => now()->toDateString(),
            'statut' => 'EN_COURS',
            'cree_par' => 1,
        ]);
        $immo->update(['statut' => 'EN_REPARATION']);

        Livewire::actingAs($this->admin())
            ->test(ReparationForm::class)
            ->call('openCloture', $maintenance->id)
            ->assertSet('mode', 'CLOTURE')
            ->set('cout_reel', '80.00')
            ->set('date_retour', now()->toDateString())
            ->call('cloturer')
            ->assertDispatched('immobilisation-refresh');

        $this->assertDatabaseHas('maintenances', ['id' => $maintenance->id, 'statut' => 'TERMINEE', 'cout_reel' => 80.0]);
        $this->assertDatabaseHas('immobilisations', ['id' => $immo->id, 'statut' => 'EN_SERVICE']);
        $this->assertDatabaseHas('immobilisation_historique', [
            'immobilisation_id' => $immo->id,
            'action' => 'RETOUR_REPARATION',
        ]);
    }

    public function test_reparation_cout_inferieur_acquisition_pas_d_alerte(): void
    {
        $immo = $this->creerImmo();
        $maintenance = Maintenance::create([
            'immobilisation_id' => $immo->id,
            'type_maintenance' => 'REPARATION',
            'motif' => 'Révision',
            'date_maintenance' => now()->toDateString(),
            'statut' => 'EN_COURS',
            'cree_par' => 1,
        ]);
        $immo->update(['statut' => 'EN_REPARATION']);

        Livewire::actingAs($this->admin())
            ->test(ReparationForm::class)
            ->call('openCloture', $maintenance->id)
            ->set('cout_reel', '50.00')
            ->set('date_retour', now()->toDateString())
            ->call('cloturer')
            ->assertNotDispatched('openCession');

        $this->assertDatabaseMissing('cessions', ['immobilisation_id' => $immo->id]);
        $this->assertDatabaseMissing('immobilisation_historique', [
            'immobilisation_id' => $immo->id,
            'action' => 'ALERTE_COUT_EXCEDE',
        ]);
    }

    public function test_reparation_cout_superieur_acquisition_declenche_alerte_et_proposition_non_automatique(): void
    {
        $immo = $this->creerImmo();
        $maintenance = Maintenance::create([
            'immobilisation_id' => $immo->id,
            'type_maintenance' => 'REPARATION',
            'motif' => 'Remplacement moteur',
            'date_maintenance' => now()->toDateString(),
            'statut' => 'EN_COURS',
            'cree_par' => 1,
        ]);
        $immo->update(['statut' => 'EN_REPARATION']);

        Livewire::actingAs($this->admin())
            ->test(ReparationForm::class)
            ->call('openCloture', $maintenance->id)
            ->set('cout_reel', '1300.00')
            ->set('date_retour', now()->toDateString())
            ->call('cloturer')
            ->assertDispatched('openCession');

        $this->assertDatabaseHas('maintenances', ['id' => $maintenance->id, 'statut' => 'TERMINEE']);
        $this->assertDatabaseHas('immobilisations', ['id' => $immo->id, 'statut' => 'EN_SERVICE']);
        $this->assertDatabaseHas('immobilisation_historique', [
            'immobilisation_id' => $immo->id,
            'action' => 'ALERTE_COUT_EXCEDE',
        ]);
        $this->assertDatabaseMissing('cessions', ['immobilisation_id' => $immo->id]);
        $this->assertDatabaseMissing('immobilisations', ['id' => $immo->id, 'statut' => 'A_CEDER']);

        $detail = Livewire::actingAs($this->admin())
            ->test(ImmobilisationDetail::class, ['immobilisation' => $immo->fresh()])
            ->assertOk();
        $this->assertTrue((bool) $detail->instance()->alerteCoutExcede);
    }

    public function test_affectation_refuse_employe_hors_departement(): void
    {
        $autreEmploye = Employe::create([
            'matricule' => 'EMP-HORS-DEP-'.uniqid(),
            'nom' => 'Test',
            'prenom' => 'Hors',
            'date_embauche' => '2026-01-01',
            'departement_id' => 2,
            'statut' => 'ACTIF',
        ]);

        $immo = $this->creerImmo();

        Livewire::actingAs($this->admin())
            ->test(AffectationForm::class)
            ->call('open', $immo->id)
            ->set('departement_id', '1')
            ->set('employe_id', (string) $autreEmploye->id)
            ->set('date_affectation', now()->toDateString())
            ->call('save')
            ->assertHasErrors('employe_id');

        $this->assertDatabaseMissing('immobilisation_affectations', ['immobilisation_id' => $immo->id]);
        $this->assertDatabaseHas('immobilisations', ['id' => $immo->id, 'employe_affecte_id' => null]);
    }

    public function test_amortissement_termine_detecte_fin_de_vie(): void
    {
        $immo = $this->creerImmo([
            'date_acquisition' => '2024-01-15',
            'date_mise_en_service' => '2024-01-15',
            'duree_utilisation_annees' => 1,
        ]);
        app(DepreciationService::class)->genererCalendrier($immo->fresh());

        $detail = Livewire::actingAs($this->admin())
            ->test(ImmobilisationDetail::class, ['immobilisation' => $immo])
            ->assertOk();

        $this->assertSame('TERME', $detail->instance()->calcul['statut']);
        $this->assertTrue((bool) $detail->instance()->amortissementTermine);
    }

    public function test_maintenir_en_service_enregistre_justification(): void
    {
        $immo = $this->creerImmo([
            'date_acquisition' => '2024-01-15',
            'date_mise_en_service' => '2024-01-15',
            'duree_utilisation_annees' => 1,
        ]);

        Livewire::actingAs($this->admin())
            ->test(ImmobilisationDetail::class, ['immobilisation' => $immo])
            ->set('showMaintienForm', true)
            ->set('justification_maintien', 'Équipement encore opérationnel et indispensable au service.')
            ->call('maintenirEnService')
            ->assertDispatched('notify');

        $this->assertDatabaseHas('immobilisation_historique', [
            'immobilisation_id' => $immo->id,
            'action' => 'MAINTIEN_SERVICE',
        ]);
        $this->assertDatabaseHas('immobilisations', ['id' => $immo->id, 'statut' => 'EN_SERVICE']);
    }

    public function test_transition_de_statut_non_autorisee_bloquee(): void
    {
        $immo = $this->creerImmo(['statut' => 'CEDE']);

        Livewire::actingAs($this->admin())
            ->test(ImmobilisationForm::class)
            ->call('openEdit', $immo->id)
            ->assertSet('statut', 'CEDE')
            ->set('statut', 'EN_SERVICE')
            ->call('save')
            ->assertHasErrors('statut');

        $this->assertDatabaseHas('immobilisations', ['id' => $immo->id, 'statut' => 'CEDE']);
    }

    public function test_transition_de_statut_autorisee_mise_a_jour_ok(): void
    {
        $immo = $this->creerImmo();

        Livewire::actingAs($this->admin())
            ->test(ImmobilisationForm::class)
            ->call('openEdit', $immo->id)
            ->set('statut', 'A_CEDER')
            ->call('save');

        $this->assertDatabaseHas('immobilisations', ['id' => $immo->id, 'statut' => 'A_CEDER']);
    }

    public function test_demarrer_reparation_requiert_permission(): void
    {
        $employe = User::whereHas('roles', fn ($q) => $q->where('name', 'EMPLOYE'))->firstOrFail();
        $immo = $this->creerImmo();

        try {
            Livewire::actingAs($employe)
                ->test(ReparationForm::class)
                ->call('open', $immo->id)
                ->set('motif', 'Panne')
                ->set('date_maintenance', now()->toDateString())
                ->call('save');
        } catch (AuthorizationException) {
        }

        $this->assertDatabaseMissing('maintenances', ['immobilisation_id' => $immo->id]);
        $this->assertDatabaseHas('immobilisations', ['id' => $immo->id, 'statut' => 'EN_SERVICE']);
    }

    public function test_export_refuse_sans_permission_immobilisation_export(): void
    {
        $employe = User::whereHas('roles', fn ($q) => $q->where('name', 'EMPLOYE'))->firstOrFail();

        $this->actingAs($employe)
            ->get('/immobilisations/export/liste/pdf')
            ->assertForbidden();
    }

    public function test_departement_filtre_les_employes_dans_le_formulaire(): void
    {
        $immo = $this->creerImmo();

        $form = Livewire::actingAs($this->admin())
            ->test(AffectationForm::class)
            ->call('open', $immo->id)
            ->assertSet('departement_id', (string) ($immo->departement_id ?? ''));

        $form->set('departement_id', '1');
        $this->assertGreaterThan(0, $form->instance()->render()->getData()['employes']->count());
    }

    public function test_cession_suggeree_puis_validation_arrete_l_amortissement(): void
    {
        $immo = $this->creerImmo(['statut' => 'A_CEDER']);

        Livewire::actingAs($this->admin())
            ->test(CessionForm::class)
            ->call('open', $immo->id, true)
            ->assertSet('suggestion_automatique', true)
            ->set('acquereur', 'M. Achille L.')
            ->set('date_cession', '2026-08-05')
            ->set('valeur_cession', '250.00')
            ->call('save');

        $cession = Cession::where('immobilisation_id', $immo->id)->firstOrFail();
        $this->assertSame('EN_ATTENTE', $cession->statut);
        $this->assertTrue((bool) $cession->suggestion_automatique);

        Livewire::actingAs($this->admin())
            ->test(CessionList::class)
            ->call('validerCession', $cession->id);

        $this->assertDatabaseHas('cessions', ['id' => $cession->id, 'statut' => 'VALIDEE', 'valide_par' => 1]);
        $this->assertDatabaseHas('immobilisations', ['id' => $immo->id, 'statut' => 'CEDE']);

        $amort = Amortissement::where('immobilisation_id', $immo->id)->orderByDesc('periode')->first();
        $this->assertSame('ARRETE', $amort->statut);
        $this->assertDatabaseHas('immobilisation_historique', [
            'immobilisation_id' => $immo->id,
            'action' => 'VALIDATION_CESSION',
        ]);
    }

    public function test_cession_refusee_remet_le_materiel_en_service(): void
    {
        $immo = $this->creerImmo();

        $cession = Cession::create([
            'immobilisation_id' => $immo->id,
            'date_cession' => now()->toDateString(),
            'valeur_cession' => 100.00,
            'acquereur' => 'Testeur',
            'mode_paiement' => 'ESPECES',
            'statut' => 'EN_ATTENTE',
            'cree_par' => 1,
        ]);
        $immo->update(['statut' => 'A_CEDER']);

        Livewire::actingAs($this->admin())
            ->test(CessionList::class)
            ->call('refuserCession', $cession->id);

        $this->assertDatabaseHas('cessions', ['id' => $cession->id, 'statut' => 'REFUSEE']);
        $this->assertDatabaseHas('immobilisations', ['id' => $immo->id, 'statut' => 'EN_SERVICE']);
    }

    public function test_listes_et_dashboard_rendent_sans_erreur(): void
    {
        $immo = $this->creerImmo();
        $admin = $this->admin();

        Livewire::actingAs($admin)->test(ImmobilisationList::class)->assertOk()->assertSee($immo->code_qr);
        Livewire::actingAs($admin)->test(AmortissementList::class)->assertOk();
        Livewire::actingAs($admin)->test(MaintenanceList::class)->assertOk();
        Livewire::actingAs($admin)->test(CessionList::class)->assertOk();
        Livewire::actingAs($admin)->test(ImmobilisationDashboard::class)->assertOk();
    }

    public function test_regeneration_du_calendrier(): void
    {
        $immo = $this->creerImmo();
        Amortissement::where('immobilisation_id', $immo->id)->delete();

        Livewire::actingAs($this->admin())
            ->test(AmortissementList::class)
            ->call('regenererCalendrier', $immo->id);

        $this->assertCount(48, Amortissement::where('immobilisation_id', $immo->id)->get());
    }

    public function test_validation_cession_generer_une_ecriture_comptable(): void
    {
        $immo = $this->creerImmo(['statut' => 'A_CEDER']);

        $cession = Cession::create([
            'immobilisation_id' => $immo->id,
            'date_cession' => '2026-08-05',
            'valeur_cession' => 900.00,
            'acquereur' => 'M. Achille L.',
            'mode_paiement' => 'BANQUE',
            'statut' => 'EN_ATTENTE',
            'cree_par' => 1,
        ]);

        Livewire::actingAs($this->admin())
            ->test(CessionList::class)
            ->call('validerCession', $cession->id);

        $posting = FinancialPosting::where('module', 'IMMOBILISATION')
            ->where('action', 'CESSION')
            ->where('source_type', 'asset_disposal')
            ->where('source_id', $immo->id)
            ->firstOrFail();

        $this->assertSame('IMMO_CESSION', $posting->postingRule?->code);
        $this->assertEquals(900.0, (float) $posting->montant);

        $posting->load('lines.planComptable');
        $lignes = $posting->lines;
        $totalDebit = $lignes->sum(fn ($l) => (float) $l->debit);
        $totalCredit = $lignes->sum(fn ($l) => (float) $l->credit);
        $this->assertEqualsWithDelta($totalDebit, $totalCredit, 0.01);

        $vnc = app(DepreciationService::class)->calculer($immo, Carbon::parse('2026-08-05'))['vnc'];
        $this->assertEqualsWithDelta((float) $vnc, (float) $lignes->first(fn ($l) => $l->planComptable?->code === '231')?->credit, 0.01);
        $this->assertEqualsWithDelta(900.0, (float) $lignes->first(fn ($l) => $l->planComptable?->code === '5011')?->debit, 0.01);
    }

    public function test_commande_poster_amortissements_poste_une_fois_par_periode(): void
    {
        $immo = $this->creerImmo();
        $moisCourant = now()->format('Y-m');

        Artisan::call('immobilisations:poster-amortissements', ['--month' => $moisCourant]);
        Artisan::call('immobilisations:poster-amortissements', ['--month' => $moisCourant]);

        $postings = FinancialPosting::where('module', 'IMMOBILISATION')
            ->where('action', 'AMORTISSEMENT')
            ->where('source_type', 'depreciation')
            ->where('source_id', $immo->id)
            ->whereBetween('date_operation', [$moisCourant.'-01', Carbon::parse($moisCourant.'-01')->endOfMonth()->toDateString()])
            ->get();

        $this->assertCount(1, $postings);
        $this->assertSame('IMMO_AMORTISSEMENT', $postings->first()->postingRule?->code);

        $attendu = Amortissement::where('immobilisation_id', $immo->id)
            ->where('annee', (int) now()->year)
            ->where('mois', (int) now()->month)
            ->first();
        $this->assertEqualsWithDelta((float) $attendu->amortissement_periode, (float) $postings->first()->montant, 0.01);
        $this->assertSame($moisCourant, $postings->first()->meta_data['period'] ?? null);
    }
}
