<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AddImmobilisationPermissionsSeeder extends Seeder
{
    private array $nouvelles = [
        'immobilisation.affecter',
        'immobilisation.reparer',
        'immobilisation.cession.valider',
        'immobilisation.export',
        'immobilisation.document',
    ];

    public function run(): void
    {
        app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();

        $ids = [];
        foreach ($this->nouvelles as $name) {
            $ids[] = Permission::findOrCreate($name, 'web')->id;
        }

        $roles = ['SUPER_ADMIN', 'DIRECTEUR_PAYS', 'DIRECTEUR_FINANCIER', 'LOGISTICIEN'];
        foreach ($roles as $roleName) {
            $role = Role::findByName($roleName);
            $role->givePermissionTo($ids);
        }

        $this->command?->info('Permissions immobilisations étendues : ' . implode(', ', $this->nouvelles));
    }
}
