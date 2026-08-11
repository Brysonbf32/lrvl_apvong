<?php

namespace Tests\Feature\RH;

use App\Domain\RH\Models\Employe;
use App\Domain\RH\Models\EmployeRepartition;
use App\Domain\Tresorerie\Models\Financement;
use App\Http\Livewire\RH\RepartitionForm;
use App\Http\Livewire\RH\RepartitionList;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Livewire\Livewire;
use Tests\TestCase;

class RepartitionModuleTest extends TestCase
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

    private function employe(): Employe
    {
        return Employe::where('statut', 'ACTIF')->firstOrFail();
    }

    private function financement(): Financement
    {
        return Financement::where('statut', 'ACTIF')->firstOrFail();
    }

    private function baseData(): array
    {
        return [
            'employe_id' => (string) $this->employe()->id,
            'financement_id' => (string) $this->financement()->id,
            'pourcentage' => '100.00',
            'date_debut' => now()->startOfMonth()->toDateString(),
            'date_fin' => '',
        ];
    }

    public function test_creation_repartition_complete(): void
    {
        $data = $this->baseData();

        Livewire::actingAs($this->admin())
            ->test(RepartitionForm::class)
            ->call('openCreate')
            ->set($data)
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('employe_repartitions', [
            'employe_id' => (int) $data['employe_id'],
            'financement_id' => (int) $data['financement_id'],
            'pourcentage' => '100.00',
            'date_debut' => $data['date_debut'],
            'date_fin' => null,
        ]);

        $repartition = EmployeRepartition::orderByDesc('id')->first();
        $this->assertDatabaseHas('audit_trail', [
            'table_cible' => 'employe_repartitions',
            'enregistrement_id' => $repartition->id,
            'action' => 'CREATE',
        ]);
    }

    public function test_refuse_si_total_superieur_a_100(): void
    {
        $premiere = EmployeRepartition::create([
            'employe_id' => $this->employe()->id,
            'financement_id' => $this->financement()->id,
            'pourcentage' => '60.00',
            'date_debut' => now()->startOfMonth()->toDateString(),
            'cree_par' => $this->admin()->id,
        ]);

        $autre = Financement::where('statut', 'ACTIF')
            ->where('id', '!=', $premiere->financement_id)
            ->first() ?? $this->financement();

        Livewire::actingAs($this->admin())
            ->test(RepartitionForm::class)
            ->call('openCreate')
            ->set([
                'employe_id' => (string) $premiere->employe_id,
                'financement_id' => (string) $autre->id,
                'pourcentage' => '50.00',
                'date_debut' => now()->startOfMonth()->toDateString(),
                'date_fin' => '',
            ])
            ->call('save')
            ->assertHasErrors('pourcentage');

        $this->assertDatabaseCount('employe_repartitions', 1);
    }

    public function test_accepte_total_egal_a_100(): void
    {
        $premiere = EmployeRepartition::create([
            'employe_id' => $this->employe()->id,
            'financement_id' => $this->financement()->id,
            'pourcentage' => '40.00',
            'date_debut' => now()->startOfMonth()->toDateString(),
            'cree_par' => $this->admin()->id,
        ]);

        $autre = Financement::where('statut', 'ACTIF')
            ->where('id', '!=', $premiere->financement_id)
            ->first() ?? $this->financement();

        Livewire::actingAs($this->admin())
            ->test(RepartitionForm::class)
            ->call('openCreate')
            ->set([
                'employe_id' => (string) $premiere->employe_id,
                'financement_id' => (string) $autre->id,
                'pourcentage' => '60.00',
                'date_debut' => now()->startOfMonth()->toDateString(),
                'date_fin' => '',
            ])
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseCount('employe_repartitions', 2);
    }

    public function test_employe_repartition_complete_helper(): void
    {
        $employe = $this->employe();

        EmployeRepartition::create([
            'employe_id' => $employe->id,
            'financement_id' => $this->financement()->id,
            'pourcentage' => '60.00',
            'date_debut' => now()->subMonth()->startOfMonth()->toDateString(),
            'cree_par' => $this->admin()->id,
        ]);

        EmployeRepartition::create([
            'employe_id' => $employe->id,
            'financement_id' => $this->financement()->id,
            'pourcentage' => '40.00',
            'date_debut' => now()->subMonth()->startOfMonth()->toDateString(),
            'cree_par' => $this->admin()->id,
        ]);

        $repartition = $employe->repartitionEffective();
        $this->assertCount(2, $repartition);
        $this->assertTrue($employe->repartitionComplete());
    }

    public function test_modification_repartition(): void
    {
        $repartition = EmployeRepartition::create([
            'employe_id' => $this->employe()->id,
            'financement_id' => $this->financement()->id,
            'pourcentage' => '100.00',
            'date_debut' => now()->startOfMonth()->toDateString(),
            'cree_par' => $this->admin()->id,
        ]);

        Livewire::actingAs($this->admin())
            ->test(RepartitionForm::class)
            ->dispatch('openEditRepartition', $repartition->id)
            ->set('pourcentage', '100.00')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('employe_repartitions', [
            'id' => $repartition->id,
            'pourcentage' => '100.00',
        ]);
    }

    public function test_suppression_repartition(): void
    {
        $repartition = EmployeRepartition::create([
            'employe_id' => $this->employe()->id,
            'financement_id' => $this->financement()->id,
            'pourcentage' => '100.00',
            'date_debut' => now()->startOfMonth()->toDateString(),
            'cree_par' => $this->admin()->id,
        ]);

        Livewire::actingAs($this->admin())
            ->test(RepartitionList::class)
            ->call('delete', $repartition->id);

        $this->assertDatabaseMissing('employe_repartitions', ['id' => $repartition->id]);
    }
}
