<?php

namespace Tests\Feature\Paie;

use App\Domain\Paie\Models\AvancePret;
use App\Domain\Paie\Models\BulletinPaie;
use App\Domain\Paie\Models\PaiementSalaire;
use App\Domain\RH\Models\Conge;
use App\Domain\RH\Models\Contrat;
use App\Domain\RH\Models\Employe;
use App\Domain\RH\Models\EmployeRepartition;
use App\Domain\RH\Models\Presence;
use App\Domain\RH\Models\TypeConge;
use App\Domain\Tresorerie\Models\Financement;
use App\Domain\Tresorerie\Models\FinancialAccount;
use App\Domain\Tresorerie\Models\MouvementTresorerie;
use App\Models\User;
use App\Services\PayrollService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Tests\TestCase;

class PayrollServiceTest extends TestCase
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

    private function service(): PayrollService
    {
        return app(PayrollService::class);
    }

    private function employe(array $overrides = []): Employe
    {
        return Employe::create(array_merge([
            'nom' => 'Test'.Str::upper(Str::random(4)),
            'prenom' => 'Pr'.Str::random(3),
            'date_embauche' => now()->subYears(3)->toDateString(),
            'statut' => 'ACTIF',
            'mode_paiement' => 'BANQUE',
            'compte_financier_id' => FinancialAccount::where('statut', 'ACTIVE')->value('id'),
            'banque' => 'Banque Test',
            'numero_compte' => '0000'.Str::random(6),
        ], $overrides));
    }

    private function contrat(Employe $employe, float $salaire = 2600): Contrat
    {
        return Contrat::create([
            'employe_id' => $employe->id,
            'type_contrat' => 'CDI',
            'date_debut' => $employe->date_embauche,
            'salaire' => $salaire,
            'statut' => 'ACTIF',
        ]);
    }

    private function financement(): Financement
    {
        return Financement::where('statut', 'ACTIF')->firstOrFail();
    }

    private function repartition(Employe $employe): void
    {
        EmployeRepartition::create([
            'employe_id' => $employe->id,
            'financement_id' => $this->financement()->id,
            'pourcentage' => 100.00,
            'date_debut' => now()->startOfYear()->toDateString(),
            'cree_par' => $this->admin()->id,
        ]);
    }

    private function jourOuvre(): string
    {
        $jour = Carbon::parse(now()->format('Y-m-01'));
        $feries = array_flip(Conge::joursFeriesGabon((int) $jour->year));

        while ($jour->isWeekend() || isset($feries[$jour->format('Y-m-d')])) {
            $jour->addDay();
        }

        return $jour->toDateString();
    }

    public function test_conge_paye_non_deduit(): void
    {
        $employe = $this->employe();
        $this->contrat($employe, 2600);
        $this->repartition($employe);

        $type = TypeConge::create(['nom' => 'Conge paye test', 'nb_jours_par_an' => 30, 'paye' => true]);
        $jour = $this->jourOuvre();

        Conge::create([
            'employe_id' => $employe->id,
            'type_conge_id' => $type->id,
            'date_debut' => $jour,
            'date_fin' => $jour,
            'nb_jours' => 1,
            'statut' => 'APPROUVE',
        ]);

        Presence::create(['employe_id' => $employe->id, 'date_jour' => $jour, 'statut' => 'CONGE']);

        $calcul = $this->service()->calculerPourEmploye($employe, now()->format('Y-m'));

        $this->assertSame(0, $calcul['nb_absences']);
        $this->assertSame(0.0, $calcul['jours_conge_non_paye']);
        $this->assertNotContains('CONGE_NON_PAYE', collect($calcul['deductions'])->pluck('rubrique')->all());
        $this->assertSame(2600.0, $calcul['salaire_base']);
    }

    public function test_conge_non_paye_deduit_au_salaire_journalier(): void
    {
        $employe = $this->employe();
        $this->contrat($employe, 2600);
        $this->repartition($employe);

        $type = TypeConge::create(['nom' => 'Conge sans solde', 'paye' => false]);
        $jour = $this->jourOuvre();

        Conge::create([
            'employe_id' => $employe->id,
            'type_conge_id' => $type->id,
            'date_debut' => $jour,
            'date_fin' => $jour,
            'nb_jours' => 1,
            'statut' => 'APPROUVE',
        ]);

        $calcul = $this->service()->calculerPourEmploye($employe, now()->format('Y-m'));

        $this->assertSame(1.0, $calcul['jours_conge_non_paye']);
        $this->assertSame(0, $calcul['nb_absences']);
        $this->assertContains(
            ['rubrique' => 'CONGE_NON_PAYE', 'montant' => 100.0],
            $calcul['deductions']
        );
    }

    public function test_absence_deduite_hors_conges(): void
    {
        $employe = $this->employe();
        $this->contrat($employe, 2600);
        $this->repartition($employe);

        $jour = $this->jourOuvre();

        Presence::create(['employe_id' => $employe->id, 'date_jour' => $jour, 'statut' => 'ABSENT']);

        $calcul = $this->service()->calculerPourEmploye($employe, now()->format('Y-m'));

        $this->assertSame(1, $calcul['nb_absences']);
        $this->assertContains(
            ['rubrique' => 'RETENUE_ABSENCE', 'montant' => 100.0],
            $calcul['deductions']
        );
    }

    public function test_avance_pret_actif_retenu(): void
    {
        $employe = $this->employe();
        $this->contrat($employe, 2600);
        $this->repartition($employe);

        AvancePret::create([
            'employe_id' => $employe->id,
            'type' => 'PRET',
            'montant' => 1000.00,
            'montant_retenu' => 100.00,
            'solde_restant' => 900.00,
            'motif' => 'Pret test',
            'date_demande' => now()->toDateString(),
            'date_debut_retenue' => now()->startOfMonth()->toDateString(),
            'nb_echeances' => 9,
            'echeance_montant' => 100.00,
            'statut' => 'VALIDE',
        ]);

        $calcul = $this->service()->calculerPourEmploye($employe, now()->format('Y-m'));

        $this->assertSame(100.0, $calcul['retenues_avances']);
        $this->assertContains(
            ['rubrique' => 'AVANCE_PRET', 'montant' => 100.0],
            $calcul['deductions']
        );
    }

    public function test_enregistrement_bulletin_stocke_repartition_et_anomalies(): void
    {
        $employe = $this->employe();
        $this->contrat($employe, 2600);
        $this->repartition($employe);

        $this->actingAs($this->admin());

        $bulletin = $this->service()->enregistrerBulletin($employe, now()->format('Y-m'));

        $this->assertNotNull($bulletin);
        $this->assertNotEmpty($bulletin->repartition_data);
        $this->assertSame(100.0, (float) $bulletin->repartition_data[0]['pourcentage']);
        $this->assertFalse($this->service()->aAnomaliesBloquantes($bulletin->anomalies ?? []));
        $this->assertEquals(0, (int) $bulletin->nb_absences);
    }

    public function test_anomalie_bloquante_sans_repartition(): void
    {
        $employe = $this->employe();
        $this->contrat($employe, 2600);

        $anomalies = $this->service()->controlerAnomalies($employe, now()->format('Y-m'));

        $this->assertTrue($this->service()->aAnomaliesBloquantes($anomalies));
        $this->assertNotEmpty(
            collect($anomalies)->filter(fn ($a) => $a['bloquante'] && str_contains($a['message'], 'Répartition'))->all()
        );
    }

    public function test_paiement_bulletin_cree_decaissement_tresorerie(): void
    {
        $employe = $this->employe();
        $this->contrat($employe, 2600);
        $this->repartition($employe);

        $this->actingAs($this->admin());

        $bulletin = $this->service()->enregistrerBulletin($employe, now()->format('Y-m'));
        $bulletin->update(['statut' => 'VALIDE']);

        $compte = FinancialAccount::where('statut', 'ACTIVE')->firstOrFail();
        $compte->update(['solde_actuel' => 100000]);

        $paiement = PaiementSalaire::create([
            'bulletin_id' => $bulletin->id,
            'employe_id' => $employe->id,
            'periode' => $bulletin->periode,
            'date_paiement' => now()->toDateString(),
            'mode_paiement' => 'VIREMENT',
            'financial_account_id' => $compte->id,
            'montant' => (float) $bulletin->salaire_net,
            'statut' => 'EFFECTUE',
            'cree_par' => $this->admin()->id,
        ]);

        $saved = $this->service()->payerBulletin($paiement);

        $this->assertNotNull($saved->mouvement_id);
        $this->assertDatabaseHas('mouvements_tresorerie', [
            'id' => $saved->mouvement_id,
            'source_module' => 'PAIE',
            'type_mouvement' => MouvementTresorerie::TYPE_DISBURSEMENT,
            'financial_account_id' => $compte->id,
        ]);

        $this->assertDatabaseHas('financial_postings', [
            'module' => 'PAIE',
            'action' => 'PAIEMENT_SALAIRE',
            'source_type' => 'paie',
            'source_id' => $paiement->id,
        ]);
    }

    public function test_paiement_sans_compte_financier_refuse(): void
    {
        $employe = $this->employe(['compte_financier_id' => null]);
        $this->contrat($employe, 2600);
        $this->repartition($employe);

        $this->actingAs($this->admin());

        $bulletin = $this->service()->enregistrerBulletin($employe, now()->format('Y-m'));

        $paiement = PaiementSalaire::create([
            'bulletin_id' => $bulletin->id,
            'employe_id' => $employe->id,
            'periode' => $bulletin->periode,
            'date_paiement' => now()->toDateString(),
            'mode_paiement' => 'ESPECES',
            'montant' => (float) $bulletin->salaire_net,
            'statut' => 'EFFECTUE',
            'cree_par' => $this->admin()->id,
        ]);

        $this->expectException(\RuntimeException::class);

        $this->service()->payerBulletin($paiement);
    }
}
