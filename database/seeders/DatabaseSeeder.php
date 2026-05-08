<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Création de l'admin
        DB::table('users')->insert([
            'name' => 'Admin System',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        // 2. Création des médecins
        $medecins = [
            [
                'first_name' => 'Jean',
                'last_name' => 'Dupont',
                'specialty' => 'Cardiologie',
                'phone' => '0612345678',
                'address' => '12 Rue de Paris, 75001 Paris',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'first_name' => 'Marie',
                'last_name' => 'Martin',
                'specialty' => 'Pédiatrie',
                'phone' => '0623456789',
                'address' => '45 Avenue des Fleurs, 69002 Lyon',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'first_name' => 'Pierre',
                'last_name' => 'Durand',
                'specialty' => 'Dermatologie',
                'phone' => '0634567890',
                'address' => '78 Boulevard Saint-Michel, 13003 Marseille',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ];

        foreach ($medecins as $medecin) {
            DB::table('medecins')->insert($medecin);
        }

        // 3. Création d'un patient test
        $userId = DB::table('users')->insertGetId([
            'name' => 'Jean Test',
            'email' => 'patient@example.com',
            'password' => Hash::make('password'),
            'role' => 'patient',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        DB::table('patients')->insert([
            'user_id' => $userId,
            'first_name' => 'Jean',
            'last_name' => 'Test',
            'birth_date' => '1990-05-15',
            'gender' => 'male',
            'address' => '123 Rue de Test, 75000 Paris',
            'phone' => '0678901234',
            'medical_history' => 'Hypertension artérielle',
            'allergies' => 'Pénicilline',
            'current_treatments' => 'Aucun traitement actuel',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        // 4. Création d'un rendez-vous (NOTE: utilisation de 'rendez_vous' pas 'rendez_vouses')
        DB::table('rendez_vous')->insert([
            'patient_id' => 1,
            'medecin_id' => 1,
            'appointment_date' => Carbon::tomorrow()->setTime(14, 30),
            'status' => 'scheduled',
            'reason' => 'Consultation de routine',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        // 5. Création d'une consultation
        DB::table('consultations')->insert([
            'patient_id' => 1,
            'medecin_id' => 1,
            'rendez_vous_id' => null,
            'consultation_date' => Carbon::yesterday(),
            'diagnosis' => 'Examen de routine - tout va bien',
            'prescription' => 'Repos et bonne alimentation',
            'notes' => 'Patient en bonne santé',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        $this->command->info('Base de données initialisée avec succès !');
        $this->command->info('Admin: admin@example.com / password');
        $this->command->info('Patient: patient@example.com / password');
    }
}
