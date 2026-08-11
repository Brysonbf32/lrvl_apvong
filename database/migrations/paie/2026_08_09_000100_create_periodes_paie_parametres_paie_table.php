<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('periodes_paie', function (Blueprint $table) {
            $table->id();
            $table->string('periode', 20)->unique();
            $table->string('libelle', 100)->nullable();
            $table->date('date_debut')->nullable();
            $table->date('date_fin')->nullable();
            $table->string('statut', 20)->default('BROUILLON');
            $table->timestamp('date_calcul')->nullable();
            $table->timestamp('date_validation')->nullable();
            $table->timestamp('date_paiement')->nullable();
            $table->timestamp('date_cloture')->nullable();
            $table->foreignId('cree_par')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('valide_par')->nullable()->constrained('users')->nullOnDelete();
            $table->decimal('total_brut', 18, 2)->default(0);
            $table->decimal('total_charges_patronales', 18, 2)->default(0);
            $table->decimal('total_net', 18, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('parametres_paie', function (Blueprint $table) {
            $table->id();
            $table->string('cle', 50)->unique();
            $table->string('libelle', 150);
            $table->text('valeur')->nullable();
            $table->string('type', 20)->default('string');
            $table->timestamps();
        });

        Schema::table('bulletins_paie', function (Blueprint $table) {
            $table->foreignId('periode_paie_id')->nullable()->after('periode')
                ->constrained('periodes_paie')->nullOnDelete();
            $table->decimal('charges_patronales', 18, 2)->nullable()->after('total_deductions');
        });

        $parametres = [
            // Identité & période
            ['cle' => 'devise', 'libelle' => 'Devise des salaires', 'valeur' => 'USD', 'type' => 'string'],
            ['cle' => 'periodicite', 'libelle' => 'Périodicité de paie', 'valeur' => 'mensuelle', 'type' => 'string'],
            ['cle' => 'jours_travailles_mois', 'libelle' => 'Jours travaillés par mois', 'valeur' => '26', 'type' => 'number'],
            // Temps de travail & absences
            ['cle' => 'heures_semaine', 'libelle' => 'Heures de travail par semaine', 'valeur' => '40', 'type' => 'number'],
            ['cle' => 'taux_heure_sup_125', 'libelle' => 'Majoration heures sup +25 %', 'valeur' => '1.25', 'type' => 'number'],
            ['cle' => 'taux_heure_sup_150', 'libelle' => 'Majoration heures sup +50 %', 'valeur' => '1.50', 'type' => 'number'],
            ['cle' => 'taux_heure_sup_200', 'libelle' => 'Majoration heures sup +100 % (dimanche/férié)', 'valeur' => '2.00', 'type' => 'number'],
            ['cle' => 'retenue_absence_jour', 'libelle' => 'Retenue par jour d’absence (part du salaire journalier)', 'valeur' => '1.00', 'type' => 'number'],
            // Congés payés
            ['cle' => 'conge_annuel_jours', 'libelle' => 'Jours de congé payé par an', 'valeur' => '22', 'type' => 'number'],
            // Primes
            ['cle' => 'taux_prime_anciennete_an', 'libelle' => 'Prime d’ancienneté par année (%)', 'valeur' => '0.01', 'type' => 'number'],
            ['cle' => 'plafond_prime_anciennete', 'libelle' => 'Plafond prime d’ancienneté (%)', 'valeur' => '0.25', 'type' => 'number'],
            ['cle' => 'taux_prime_rendement', 'libelle' => 'Taux de référence prime de rendement (%)', 'valeur' => '0.05', 'type' => 'number'],
            // Impôts & cotisations
            ['cle' => 'seuil_impot', 'libelle' => 'Seuil d’imposition (salaire brut mensuel)', 'valeur' => '100.00', 'type' => 'number'],
            ['cle' => 'taux_impot', 'libelle' => 'Taux d’impôt sur le salaire (%)', 'valeur' => '0.10', 'type' => 'number'],
            ['cle' => 'taux_cotisation_salariale', 'libelle' => 'Cotisation sociale part salarié (%)', 'valeur' => '0.06', 'type' => 'number'],
            ['cle' => 'taux_cotisation_patronale', 'libelle' => 'Cotisation sociale part employeur (%)', 'valeur' => '0.15', 'type' => 'number'],
            // Arrondis
            ['cle' => 'arrondi_precision', 'libelle' => 'Précision d’arrondi (décimales)', 'valeur' => '2', 'type' => 'number'],
            // Comptes comptables
            ['cle' => 'compte_salaire_brut', 'libelle' => 'Compte salaires bruts (débit)', 'valeur' => '6411', 'type' => 'string'],
            ['cle' => 'compte_charges_patronales', 'libelle' => 'Compte charges patronales (débit)', 'valeur' => '6451', 'type' => 'string'],
            ['cle' => 'compte_dettes_salaires', 'libelle' => 'Compte dettes au personnel (crédit)', 'valeur' => '421', 'type' => 'string'],
            ['cle' => 'compte_impots_salaires', 'libelle' => 'Compte impôts & retenues salarié (crédit)', 'valeur' => '4321', 'type' => 'string'],
            ['cle' => 'compte_tresorerie', 'libelle' => 'Compte trésorerie paiement salaires', 'valeur' => '5011', 'type' => 'string'],
        ];

        foreach ($parametres as $parametre) {
            DB::table('parametres_paie')->insertOrIgnore($parametre);
        }
    }

    public function down(): void
    {
        Schema::table('bulletins_paie', function (Blueprint $table) {
            $table->dropForeign(['periode_paie_id']);
            $table->dropColumn(['periode_paie_id', 'charges_patronales']);
        });

        Schema::dropIfExists('parametres_paie');
        Schema::dropIfExists('periodes_paie');
    }
};
