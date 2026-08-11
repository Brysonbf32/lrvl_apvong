<?php

namespace Tests\Feature\Paie;

use App\Domain\Paie\Models\ParametrePaie;
use App\Domain\Paie\Models\PeriodePaie;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;
use Tests\TestCase;

class PeriodePaieTest extends TestCase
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

    private function periode(): PeriodePaie
    {
        return PeriodePaie::create([
            'periode' => '2026-'.str_pad((string) rand(1, 12), 2, '0', STR_PAD_LEFT),
            'libelle' => 'Période test',
            'date_debut' => '2026-08-01',
            'date_fin' => '2026-08-31',
            'cree_par' => $this->admin()->id,
        ]);
    }

    public function test_creation_periode_statut_brouillon(): void
    {
        $periode = $this->periode();

        $this->assertSame('BROUILLON', $periode->statut);
        $this->assertFalse($periode->estCloturee());
        $this->assertSame('2026-08-01', $periode->date_debut->toDateString());
    }

    public function test_workflow_complet_transitions_valides(): void
    {
        $periode = $this->periode();
        $admin = $this->admin();

        foreach (['CALCULEE', 'VERIFIEE', 'VALIDEE', 'APPROUVEE', 'PAYEE', 'COMPTABILISEE', 'CLOTUREE'] as $statut) {
            $periode->transitionner($statut, $admin->id);
            $this->assertSame($statut, $periode->statut);
        }

        $this->assertTrue($periode->estCloturee());
        $this->assertTrue($periode->estPayee());
        $this->assertNotNull($periode->date_cloture);
    }

    public function test_transition_saut_detape_refusee(): void
    {
        $periode = $this->periode();

        $this->expectException(\RuntimeException::class);
        $periode->transitionner('CLOTUREE');
    }

    public function test_transition_statut_inconnu_refusee(): void
    {
        $periode = $this->periode();

        $this->expectException(\InvalidArgumentException::class);
        $periode->transitionner('N'.\Str::random(4));
    }

    public function test_validation_renseigne_valide_par_et_date(): void
    {
        $periode = $this->periode();
        $admin = $this->admin();

        $periode->transitionner('CALCULEE', $admin->id);
        $periode->transitionner('VERIFIEE', $admin->id);
        $periode->transitionner('VALIDEE', $admin->id);

        $this->assertSame($admin->id, $periode->valide_par);
        $this->assertNotNull($periode->date_validation);
    }

    public function test_parametres_par_defaut_seedes(): void
    {
        $this->assertSame('USD', ParametrePaie::devise());
        $this->assertSame('421', ParametrePaie::valeur('compte_dettes_salaires'));
        $this->assertSame(0.1, ParametrePaie::taux('taux_impot'));
        $this->assertSame(1.25, ParametrePaie::taux('taux_heure_sup_125'));
        $this->assertSame(26, (int) ParametrePaie::valeur('jours_travailles_mois'));
    }

    public function test_parametre_inconnu_retourne_defaut(): void
    {
        $this->assertNull(ParametrePaie::valeur('cle_inexistante'));
        $this->assertSame(0.0, ParametrePaie::taux('cle_inexistante'));
    }

    public function test_parametre_modifiable(): void
    {
        $cle = 'taux_test_'.Str::random(4);

        ParametrePaie::create([
            'cle' => $cle,
            'libelle' => 'Taux test',
            'valeur' => '0.25',
            'type' => 'number',
        ]);

        $this->assertSame(0.25, ParametrePaie::taux($cle));
    }
}
