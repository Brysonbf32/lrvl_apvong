<?php

namespace Database\Seeders;

use App\Domain\Core\Models\Entite;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RolePermissionSeeder::class);

        $defaultEntiteId = Entite::firstOrCreate(
            ['code' => 'DEFAULT'],
            ['nom' => 'Entité par défaut', 'pays' => 'RDC', 'is_active' => true]
        )->id;

        if (!$defaultEntiteId) {
            throw new \RuntimeException('L\'entité DEFAULT est requise avant la création des utilisateurs.');
        }

        $users = [
            ['matricule' => 'ADMIN-001', 'prenom' => 'Super', 'nom' => 'Administrateur', 'email' => 'admin@apvong.org', 'role' => 'SUPER_ADMIN'],
            ['matricule' => 'PCD-001', 'prenom' => 'Jean', 'nom' => 'Mba', 'email' => 'pcd@apvong.org', 'role' => 'DIRECTEUR_PAYS'],
            ['matricule' => 'DF-001', 'prenom' => 'Paul', 'nom' => 'Biyoghe', 'email' => 'df@apvong.org', 'role' => 'DIRECTEUR_FINANCIER'],
            ['matricule' => 'CPT-001', 'prenom' => 'Marie', 'nom' => 'Obiang', 'email' => 'comptable@apvong.org', 'role' => 'COMPTABLE'],
            ['matricule' => 'TRES-001', 'prenom' => 'Pierre', 'nom' => 'Meyo', 'email' => 'tresorier@apvong.org', 'role' => 'CAISSIER'],
            ['matricule' => 'RH-001', 'prenom' => 'Alice', 'nom' => 'Ndong', 'email' => 'rh@apvong.org', 'role' => 'RH'],
            ['matricule' => 'AUD-001', 'prenom' => 'Luc', 'nom' => 'Mba', 'email' => 'auditeur@apvong.org', 'role' => 'AUDITEUR'],
            ['matricule' => 'CP-001', 'prenom' => 'Sylvie', 'nom' => 'Engone', 'email' => 'chefprojet@apvong.org', 'role' => 'CHEF_PROJET'],
            ['matricule' => 'COORD-001', 'prenom' => 'David', 'nom' => 'Nguema', 'email' => 'coordinateur@apvong.org', 'role' => 'COORDINATEUR'],
            ['matricule' => 'LOG-001', 'prenom' => 'Georges', 'nom' => 'Bekale', 'email' => 'logisticien@apvong.org', 'role' => 'LOGISTICIEN'],
            ['matricule' => 'EMP-001', 'prenom' => 'Fatima', 'nom' => 'Ali', 'email' => 'employe@apvong.org', 'role' => 'EMPLOYE'],
            ['matricule' => 'PART-001', 'prenom' => 'Banque', 'nom' => 'Mondiale', 'email' => 'partenaire@apvong.org', 'role' => 'PARTENAIRE'],
        ];

        foreach ($users as $data) {
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'matricule' => $data['matricule'],
                    'nom' => $data['nom'],
                    'prenom' => $data['prenom'],
                    'password' => bcrypt('password'),
                    'statut' => 'ACTIF',
                    'entite_id' => $defaultEntiteId,
                ]
            );
            $user->update(['entite_id' => $defaultEntiteId]);
            $user->assignRole($data['role']);
        }

        $this->call(DeviseSeeder::class);

        $employes = [
            ['matricule' => 'EMP-001', 'nom' => 'Mba', 'prenom' => 'Jean', 'email' => 'pcd@apvong.org'],
            ['matricule' => 'EMP-002', 'nom' => 'Obiang', 'prenom' => 'Marie', 'email' => 'comptable@apvong.org'],
            ['matricule' => 'EMP-003', 'nom' => 'Ndong', 'prenom' => 'Alice', 'email' => 'rh@apvong.org'],
            ['matricule' => 'EMP-004', 'nom' => 'Meyo', 'prenom' => 'Pierre', 'email' => 'tresorier@apvong.org'],
            ['matricule' => 'EMP-005', 'nom' => 'Mba', 'prenom' => 'Luc', 'email' => 'auditeur@apvong.org'],
            ['matricule' => 'EMP-006', 'nom' => 'Biyoghe', 'prenom' => 'Paul', 'email' => 'df@apvong.org'],
        ];

        foreach ($employes as $data) {
            $user = \App\Models\User::where('email', $data['email'])->first();
            if ($user && !\App\Domain\RH\Models\Employe::where('email', $data['email'])->exists()) {
                \App\Domain\RH\Models\Employe::create([
                    'user_id' => $user->id,
                    'matricule' => $data['matricule'],
                    'nom' => $data['nom'],
                    'prenom' => $data['prenom'],
                    'email' => $data['email'],
                    'date_embauche' => now(),
                    'statut' => 'ACTIF',
                ]);
            }
        }

        $this->call(AccountTypeSeeder::class);
        $this->call(AccountSeeder::class);
        $this->call(PlanComptableSeeder::class);
        $this->call(JournalSeeder::class);
        $this->call(ExerciceComptableSeeder::class);
        $this->call(FiscalYearPeriodSeeder::class);
        $this->call(CodeSequenceSeeder::class);
        $this->call(PostingRulesSeeder::class);
        $this->call(TreasuryDemoSeeder::class);
        $this->call(TauxTvaSeeder::class);
        $this->call(TypeCongeSeeder::class);
        $this->call(ImmobilisationReferenceSeeder::class);
        $this->call(AddImmobilisationPermissionsSeeder::class);
    }
}
