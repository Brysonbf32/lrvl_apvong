<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()->make(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissionsByModule = $this->definePermissions();
        $this->createPermissions($permissionsByModule);
        $this->createRoles();
        $this->assignPermissionsToRoles($permissionsByModule);
    }

    private function definePermissions(): array
    {
        return [
            'COMPTABILITE' => [
                'compabilite.plan-comptable.lister',
                'compabilite.plan-comptable.creer',
                'compabilite.plan-comptable.modifier',
                'compabilite.plan-comptable.supprimer',
                'compabilite.ecriture.lister',
                'compabilite.ecriture.creer',
                'compabilite.ecriture.modifier',
                'compabilite.ecriture.valider',
                'compabilite.ecriture.annuler',
                'compabilite.ecriture.backdater',
                'compabilite.ecriture.supprimer',
                'compabilite.ecriture.exporter',
                'compabilite.ecriture.imprimer',
                'compabilite.journal.lister',
                'compabilite.journal.creer',
                'compabilite.journal.modifier',
                'compabilite.exercice.lister',
                'compabilite.exercice.creer',
                'compabilite.exercice.modifier',
                'compabilite.exercice.supprimer',
                'compabilite.exercice.cloturer',
                'compabilite.exercice.reouvrir',
                'compabilite.budget.lister',
                'compabilite.budget.creer',
                'compabilite.budget.modifier',
                'compabilite.tva.lister',
                'compabilite.tva.declarer',
                'compabilite.etat.bilan',
                'compabilite.etat.resultat',
                'compabilite.etat.flux',
                'compabilite.etat.balance',
                'compabilite.etat.grand-livre',
            ],
            'RH' => [
                'rh.employe.lister',
                'rh.employe.creer',
                'rh.employe.modifier',
                'rh.employe.supprimer',
                'rh.departement.lister',
                'rh.departement.creer',
                'rh.departement.modifier',
                'rh.departement.supprimer',
                'rh.poste.lister',
                'rh.poste.creer',
                'rh.poste.modifier',
                'rh.poste.supprimer',
                'rh.presence.lister',
                'rh.presence.valider',
                'rh.conge.lister',
                'rh.conge.creer',
                'rh.conge.valider',
                'rh.evaluation.lister',
                'rh.evaluation.creer',
                'rh.recrutement.lister',
                'rh.recrutement.creer',
                'rh.recrutement.modifier',
                'rh.contrat.lister',
                'rh.contrat.creer',
                'rh.contrat.modifier',
                'rh.contrat.supprimer',
                'rh.formation.lister',
                'rh.formation.creer',
                'rh.formation.modifier',
                'rh.formation.supprimer',
                'rh.document.lister',
                'rh.document.creer',
                'rh.document.modifier',
                'rh.document.supprimer',
                'rh.rapport.lister',
            ],
            'TRESORERIE' => [
                'tresorerie.caisse.lister',
                'tresorerie.caisse.creer',
                'tresorerie.caisse.modifier',
                'tresorerie.banque.lister',
                'tresorerie.banque.creer',
                'tresorerie.banque.modifier',
                'tresorerie.mouvement.lister',
                'tresorerie.mouvement.creer',
                'tresorerie.mouvement.valider',
                'tresorerie.bailleur.lister',
                'tresorerie.bailleur.creer',
                'tresorerie.bailleur.modifier',
                'tresorerie.financement.lister',
                'tresorerie.financement.creer',
                'tresorerie.financement.modifier',
                'tresorerie.agr.lister',
                'tresorerie.agr.creer',
                'tresorerie.agr.modifier',
            ],
            'IMMOBILISATIONS' => [
                'immobilisation.lister',
                'immobilisation.creer',
                'immobilisation.modifier',
                'immobilisation.supprimer',
                'immobilisation.amortissement.calculer',
                'immobilisation.cession.creer',
                'immobilisation.affecter',
                'immobilisation.reparer',
                'immobilisation.cession.valider',
                'immobilisation.export',
                'immobilisation.document',
            ],
            'AUDIT' => [
                'audit.mission.lister',
                'audit.mission.creer',
                'audit.mission.modifier',
                'audit.controle.lister',
                'audit.controle.creer',
                'audit.anomalie.lister',
                'audit.anomalie.creer',
                'audit.recommandation.lister',
                'audit.recommandation.creer',
            ],
            'PAIE' => [
                'paie.bulletin.lister',
                'paie.bulletin.creer',
                'paie.bulletin.valider',
                'paie.paiement.effectuer',
                'paie.cloture.ouvrir',
                'paie.cloture.fermer',
                'paie.export',
            ],
            'PARAMETRES' => [
                'parametres.general.modifier',
                'parametres.organisation.modifier',
                'parametres.utilisateur.lister',
                'parametres.utilisateur.creer',
                'parametres.utilisateur.modifier',
                'parametres.sauvegarde.creer',
                'parametres.audit.consulter',
            ],
        ];
    }

    private function createPermissions(array $permissionsByModule): void
    {
        foreach ($permissionsByModule as $module => $names) {
            foreach ($names as $name) {
                $permission = Permission::findOrCreate($name, 'web');
                $permission->update(['code' => $name, 'module' => $module]);
            }
        }
    }

    private function createRoles(): void
    {
        $roles = [
            ['name' => 'SUPER_ADMIN', 'nom' => 'Super Administrateur', 'niveau_hierarchique' => 100],
            ['name' => 'DIRECTEUR_PAYS', 'nom' => 'Directeur Pays', 'niveau_hierarchique' => 90],
            ['name' => 'DIRECTEUR_FINANCIER', 'nom' => 'Directeur Financier', 'niveau_hierarchique' => 80],
            ['name' => 'COMPTABLE', 'nom' => 'Comptable', 'niveau_hierarchique' => 70],
            ['name' => 'RH', 'nom' => 'Ressources Humaines', 'niveau_hierarchique' => 60],
            ['name' => 'AUDITEUR', 'nom' => 'Auditeur', 'niveau_hierarchique' => 50],
            ['name' => 'CAISSIER', 'nom' => 'Caissier', 'niveau_hierarchique' => 40],
            ['name' => 'CHEF_PROJET', 'nom' => 'Chef de Projet', 'niveau_hierarchique' => 30],
            ['name' => 'COORDINATEUR', 'nom' => 'Coordinateur', 'niveau_hierarchique' => 20],
            ['name' => 'LOGISTICIEN', 'nom' => 'Logisticien', 'niveau_hierarchique' => 10],
            ['name' => 'EMPLOYE', 'nom' => 'Employé', 'niveau_hierarchique' => 5],
            ['name' => 'PARTENAIRE', 'nom' => 'Partenaire', 'niveau_hierarchique' => 3],
            ['name' => 'INVITE', 'nom' => 'Invité', 'niveau_hierarchique' => 1],
        ];

        foreach ($roles as $data) {
            $role = Role::findOrCreate($data['name'], 'web');
            $role->update([
                'code' => $data['name'],
                'nom' => $data['nom'],
                'niveau_hierarchique' => $data['niveau_hierarchique'],
                'is_active' => true,
            ]);
        }
    }

    private function assignPermissionsToRoles(array $permissionsByModule): void
    {
        $c = &$permissionsByModule;

        // Revoke all existing permissions first
        foreach (Role::all() as $role) {
            $role->syncPermissions([]);
        }

        Role::findByName('SUPER_ADMIN')->givePermissionTo(Permission::all());

        Role::findByName('DIRECTEUR_PAYS')->givePermissionTo([
            ...$c['COMPTABILITE'],
            ...$c['RH'],
            ...$c['TRESORERIE'],
            ...$c['IMMOBILISATIONS'],
            ...$c['AUDIT'],
            ...$c['PAIE'],
            ...$c['PARAMETRES'],
        ]);

        Role::findByName('DIRECTEUR_FINANCIER')->givePermissionTo([
            ...$c['COMPTABILITE'],
            ...$c['TRESORERIE'],
            ...$c['IMMOBILISATIONS'],
            ...$c['PAIE'],
            'parametres.general.modifier',
            'parametres.audit.consulter',
        ]);

        Role::findByName('COMPTABLE')->givePermissionTo([
            ...$c['COMPTABILITE'],
        ]);

        Role::findByName('CAISSIER')->givePermissionTo([
            ...$c['TRESORERIE'],
        ]);

        Role::findByName('RH')->givePermissionTo([
            ...$c['RH'],
        ]);

        Role::findByName('AUDITEUR')->givePermissionTo([
            ...$c['AUDIT'],
            'compabilite.plan-comptable.lister',
            'compabilite.ecriture.lister',
            'compabilite.journal.lister',
            'compabilite.etat.balance',
            'compabilite.etat.grand-livre',
            'rh.employe.lister',
            'rh.contrat.lister',
            'rh.document.lister',
            'rh.rapport.lister',
            'tresorerie.caisse.lister',
            'tresorerie.banque.lister',
            'tresorerie.mouvement.lister',
            'immobilisation.lister',
            'paie.bulletin.lister',
            'paie.export',
            'parametres.audit.consulter',
        ]);

        Role::findByName('CHEF_PROJET')->givePermissionTo([
            'rh.employe.lister',
            'rh.evaluation.lister', 'rh.evaluation.creer',
            'compabilite.budget.lister',
            'compabilite.etat.bilan', 'compabilite.etat.resultat',
            'parametres.audit.consulter',
        ]);

        Role::findByName('COORDINATEUR')->givePermissionTo([
            'rh.employe.lister',
            'rh.presence.lister',
            'rh.conge.lister', 'rh.conge.creer',
            'parametres.audit.consulter',
        ]);

        Role::findByName('LOGISTICIEN')->givePermissionTo([
            ...$c['IMMOBILISATIONS'],
        ]);

        Role::findByName('EMPLOYE')->givePermissionTo([
            'rh.conge.lister', 'rh.conge.creer',
            'rh.evaluation.lister',
            'rh.presence.lister',
            'paie.bulletin.lister',
        ]);

        Role::findByName('PARTENAIRE')->givePermissionTo([
            'tresorerie.bailleur.lister',
        ]);
    }
}
