<?php

namespace Tests\Feature\RH;

use App\Domain\RH\Models\Departement;
use App\Domain\RH\Models\Employe;
use App\Domain\RH\Models\Poste;
use App\Http\Livewire\RH\DepartementForm;
use App\Http\Livewire\RH\DepartementList;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Tests\TestCase;

class DepartementModuleTest extends TestCase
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

    private function baseData(): array
    {
        return [
            'code' => 'FIN-'.strtoupper(Str::random(4)),
            'nom' => 'Finance',
            'date_creation' => now()->toDateString(),
            'statut' => 'ACTIF',
        ];
    }

    public function test_creation_complete_departement(): void
    {
        $data = $this->baseData();
        $data['description'] = 'Gestion financière';
        $data['email'] = 'finance@apv.com';
        $data['telephone'] = '0123456789';
        $data['localisation'] = 'Bâtiment A';
        $data['budget_annuel'] = '500000.00';

        Livewire::actingAs($this->admin())
            ->test(DepartementForm::class)
            ->call('openCreate')
            ->set($data)
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('departements', [
            'code' => $data['code'],
            'nom' => 'Finance',
            'description' => 'Gestion financière',
            'email' => 'finance@apv.com',
            'telephone' => '0123456789',
            'localisation' => 'Bâtiment A',
            'budget_annuel' => '500000.00',
            'date_creation' => now()->toDateString(),
            'statut' => 'ACTIF',
        ]);

        $departement = Departement::where('nom', 'Finance')->firstOrFail();
        $this->assertDatabaseHas('audit_trail', [
            'table_cible' => 'departements',
            'enregistrement_id' => $departement->id,
            'action' => 'CREATE',
        ]);
    }

    public function test_code_suggere_depuis_le_nom(): void
    {
        Livewire::actingAs($this->admin())
            ->test(DepartementForm::class)
            ->call('openCreate')
            ->set('nom', 'Ressources humaines')
            ->assertSet('code', 'RESSOURCES');
    }

    public function test_champs_obligatoires(): void
    {
        Livewire::actingAs($this->admin())
            ->test(DepartementForm::class)
            ->call('openCreate')
            ->set('code', '')
            ->set('nom', '')
            ->set('date_creation', '')
            ->call('save')
            ->assertHasErrors(['code', 'nom', 'date_creation']);
    }

    public function test_code_unique(): void
    {
        $existant = Departement::create(array_merge($this->baseData(), ['entite_id' => 1]));
        $data = $this->baseData();
        $data['code'] = $existant->code;

        Livewire::actingAs($this->admin())
            ->test(DepartementForm::class)
            ->call('openCreate')
            ->set($data)
            ->call('save')
            ->assertHasErrors(['code']);
    }

    public function test_modification_avec_chef_de_departement(): void
    {
        $data = $this->baseData();
        $departement = Departement::create(array_merge($data, ['entite_id' => 1]));
        $this->assertNull($departement->responsable_id);

        $employe = Employe::where('statut', 'ACTIF')->firstOrFail();

        Livewire::actingAs($this->admin())
            ->test(DepartementForm::class)
            ->call('openEdit', $departement->id)
            ->set('responsable_id', (string) $employe->id)
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('departements', ['id' => $departement->id, 'responsable_id' => $employe->id]);
    }

    public function test_chef_de_departement_invalide_refuse(): void
    {
        $data = $this->baseData();
        $data['responsable_id'] = '99999';

        Livewire::actingAs($this->admin())
            ->test(DepartementForm::class)
            ->call('openCreate')
            ->set($data)
            ->call('save')
            ->assertHasErrors(['responsable_id']);
    }

    public function test_statut_inactif_et_filtre(): void
    {
        $data = $this->baseData();
        $data['statut'] = 'INACTIF';

        Livewire::actingAs($this->admin())
            ->test(DepartementForm::class)
            ->call('openCreate')
            ->set($data)
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('departements', ['nom' => 'Finance', 'statut' => 'INACTIF']);

        $liste = Livewire::actingAs($this->admin())
            ->test(DepartementList::class)
            ->set('selectedStatut', 'INACTIF');
        $resultats = $liste->instance()->render()->getData()['departements'];
        $this->assertTrue($resultats->every(fn ($d) => $d->statut === 'INACTIF'));
    }

    public function test_budget_annuel_negatif_refuse(): void
    {
        $data = $this->baseData();
        $data['budget_annuel'] = '-100';

        Livewire::actingAs($this->admin())
            ->test(DepartementForm::class)
            ->call('openCreate')
            ->set($data)
            ->call('save')
            ->assertHasErrors(['budget_annuel']);
    }

    public function test_recherche_par_code(): void
    {
        $data = $this->baseData();
        $data['code'] = 'LOGISTIQUE';
        Departement::create(array_merge($data, ['entite_id' => 1]));

        $liste = Livewire::actingAs($this->admin())
            ->test(DepartementList::class)
            ->set('search', 'LOGISTIQUE');
        $resultats = $liste->instance()->render()->getData()['departements'];
        $this->assertSame(1, $resultats->count());
        $this->assertSame('LOGISTIQUE', $resultats->first()->code);
    }

    public function test_structure_departement_postes_employes(): void
    {
        $departement = Departement::create(array_merge($this->baseData(), ['entite_id' => 1]));

        $poste = Poste::create([
            'titre' => 'Comptable',
            'description' => 'Comptabilité générale',
            'departement_id' => $departement->id,
            'salaire_base' => 8000.00,
        ]);

        $employe = Employe::create([
            'matricule' => 'MAT-'.strtoupper(Str::random(6)),
            'nom' => 'Test',
            'prenom' => 'Structure',
            'date_embauche' => now()->toDateString(),
            'poste_id' => $poste->id,
            'departement_id' => $departement->id,
            'statut' => 'ACTIF',
        ]);

        $this->assertSame($departement->id, $poste->departement_id);
        $this->assertSame($poste->id, $employe->poste_id);
        $this->assertSame($departement->id, $employe->departement_id);
        $this->assertSame(1, $departement->postes()->count());
        $this->assertSame(1, $departement->employes()->count());
        $this->assertSame($poste->id, $employe->poste->id);
        $this->assertSame($departement->id, $poste->departement->id);
    }

    public function test_suppression_bloquee_si_employes(): void
    {
        $departement = Departement::create(array_merge($this->baseData(), ['entite_id' => 1]));

        Employe::create([
            'matricule' => 'MAT-'.strtoupper(Str::random(6)),
            'nom' => 'Test',
            'prenom' => 'Blocage',
            'date_embauche' => now()->toDateString(),
            'departement_id' => $departement->id,
            'statut' => 'ACTIF',
        ]);

        Livewire::actingAs($this->admin())
            ->test(DepartementList::class)
            ->call('delete', $departement->id);

        $this->assertDatabaseHas('departements', ['id' => $departement->id]);
    }

    public function test_suppression_departement_vide(): void
    {
        $departement = Departement::create(array_merge($this->baseData(), ['entite_id' => 1]));

        Livewire::actingAs($this->admin())
            ->test(DepartementList::class)
            ->call('delete', $departement->id);

        $this->assertDatabaseMissing('departements', ['id' => $departement->id]);
        $this->assertDatabaseHas('audit_trail', [
            'table_cible' => 'departements',
            'enregistrement_id' => $departement->id,
            'action' => 'DELETE',
        ]);
    }

    public function test_creation_refusee_sans_permission(): void
    {
        $employe = User::whereHas('roles', fn ($q) => $q->where('name', 'EMPLOYE'))->firstOrFail();

        try {
            Livewire::actingAs($employe)
                ->test(DepartementForm::class)
                ->call('openCreate')
                ->set($this->baseData())
                ->call('save');
        } catch (AuthorizationException) {
        }

        $this->assertDatabaseMissing('departements', ['nom' => 'Finance']);
    }

    public function test_liste_visible_avec_permission_lecture(): void
    {
        Livewire::actingAs($this->admin())
            ->test(DepartementList::class)
            ->assertOk();
    }
}
