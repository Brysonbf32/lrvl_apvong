<?php

namespace Tests\Feature\Comptabilite;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class BudgetCrudTest extends TestCase
{
    use DatabaseTransactions;

    public function test_budget_page_requires_its_view_permission(): void
    {
        $user = User::create([
            'matricule' => 'TEST-BUDGET-001',
            'nom' => 'Test',
            'prenom' => 'Budget',
            'email' => 'budget-test@example.test',
            'password' => 'password',
            'statut' => 'ACTIF',
        ]);

        $this->actingAs($user)
            ->get(route('comptabilite.budgets'))
            ->assertForbidden();
    }

    public function test_tva_page_requires_its_own_view_permission(): void
    {
        $user = User::create([
            'matricule' => 'TEST-TVA-001',
            'nom' => 'Test',
            'prenom' => 'Tva',
            'email' => 'tva-test@example.test',
            'password' => 'password',
            'statut' => 'ACTIF',
        ]);

        Permission::firstOrCreate([
            'name' => 'compabilite.budget.lister',
            'guard_name' => 'web',
        ]);
        $user->givePermissionTo('compabilite.budget.lister');

        $this->actingAs($user)
            ->get(route('comptabilite.tva'))
            ->assertForbidden();
    }
}
