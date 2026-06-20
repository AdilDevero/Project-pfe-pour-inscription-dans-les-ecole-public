<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\StudentProfile;
use App\Models\EnrollmentApplication;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Administrateur FDC',
            'email' => 'admin@school.ma',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // Student 1: Pending Application
        $u1 = User::create([
            'name' => 'Yassine Belkacem',
            'email' => 'yassine@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'student',
        ]);

        $p1 = StudentProfile::create([
            'user_id' => $u1->id,
            'first_name' => 'Yassine',
            'last_name' => 'Belkacem',
            'first_name_ar' => 'ياسين',
            'last_name_ar' => 'بلكاسم',
            'cin' => 'BK564789',
            'massar_code' => 'G135429810',
            'birth_date' => '2005-04-12',
            'birth_place' => 'Casablanca',
            'phone' => '0612345678',
            'address' => '12 Rue de la Marche Verte',
            'city' => 'Casablanca',
            'guardian_name' => 'Ahmed Belkacem',
            'guardian_cin' => 'BK123456',
            'guardian_phone' => '0698765432',
            'guardian_relation' => 'Père',
            'previous_school' => 'Lycée Al Khansaa',
            'bac_year' => 2024,
            'bac_grade' => 15.50,
            'chosen_track' => 'Sciences Mathématiques A',
        ]);

        EnrollmentApplication::create([
            'student_profile_id' => $p1->id,
            'status' => 'pending',
            'submitted_at' => Carbon::now()->subHours(5),
        ]);

        // Student 2: Validated Application
        $u2 = User::create([
            'name' => 'Fatima Zahra Alami',
            'email' => 'fatima@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'student',
        ]);

        $p2 = StudentProfile::create([
            'user_id' => $u2->id,
            'first_name' => 'Fatima Zahra',
            'last_name' => 'Alami',
            'first_name_ar' => 'فاطمة الزهراء',
            'last_name_ar' => 'العلمي',
            'cin' => 'AB987654',
            'massar_code' => 'F143928401',
            'birth_date' => '2004-11-20',
            'birth_place' => 'Fès',
            'phone' => '0623456789',
            'address' => 'Lotissement Al Massira, N 45',
            'city' => 'Fès',
            'guardian_name' => 'Halima Alami',
            'guardian_cin' => 'AB654321',
            'guardian_phone' => '0676543210',
            'guardian_relation' => 'Mère',
            'previous_school' => 'Lycée Moulay Slimane',
            'bac_year' => 2023,
            'bac_grade' => 16.75,
            'chosen_track' => 'Sciences Économiques et Gestion',
        ]);

        EnrollmentApplication::create([
            'student_profile_id' => $p2->id,
            'status' => 'validated',
            'admin_notes' => 'Dossier académique excellent. Admission directe.',
            'submitted_at' => Carbon::now()->subDays(3),
            'reviewed_at' => Carbon::now()->subDays(2),
        ]);

        // Student 3: Waiting List
        $u3 = User::create([
            'name' => 'Amina Bennani',
            'email' => 'amina@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'student',
        ]);

        $p3 = StudentProfile::create([
            'user_id' => $u3->id,
            'first_name' => 'Amina',
            'last_name' => 'Bennani',
            'first_name_ar' => 'أمينة',
            'last_name_ar' => 'بناني',
            'cin' => 'R452136',
            'massar_code' => 'K132489506',
            'birth_date' => '2006-02-15',
            'birth_place' => 'Rabat',
            'phone' => '0634567890',
            'address' => 'Rue Agdal, Imm B',
            'city' => 'Rabat',
            'guardian_name' => 'Rachid Bennani',
            'guardian_cin' => 'K987654',
            'guardian_phone' => '0654321098',
            'guardian_relation' => 'Père',
            'previous_school' => 'Lycée Hassan II',
            'bac_year' => 2024,
            'bac_grade' => 12.00,
            'chosen_track' => 'Sciences Expérimentales (SVT)',
        ]);

        EnrollmentApplication::create([
            'student_profile_id' => $p3->id,
            'status' => 'waiting_list',
            'admin_notes' => 'En attente de désistement ou de places supplémentaires.',
            'submitted_at' => Carbon::now()->subDays(2),
            'reviewed_at' => Carbon::now()->subDay(),
        ]);

        // Student 4: Rejected Application
        $u4 = User::create([
            'name' => 'Omar Radi',
            'email' => 'omar@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'student',
        ]);

        $p4 = StudentProfile::create([
            'user_id' => $u4->id,
            'first_name' => 'Omar',
            'last_name' => 'Radi',
            'first_name_ar' => 'عمر',
            'last_name_ar' => 'راضي',
            'cin' => 'C987654',
            'massar_code' => 'J182930485',
            'birth_date' => '2005-09-30',
            'birth_place' => 'Marrakech',
            'phone' => '0645678901',
            'address' => 'Quartier Gueliz, Imm 4',
            'city' => 'Marrakech',
            'guardian_name' => 'Samira Radi',
            'guardian_cin' => 'C123456',
            'guardian_phone' => '0643210987',
            'guardian_relation' => 'Mère',
            'previous_school' => 'Lycée Ibn Abbad',
            'bac_year' => 2024,
            'bac_grade' => 10.50,
            'chosen_track' => 'Lettres et Sciences Humaines',
        ]);

        EnrollmentApplication::create([
            'student_profile_id' => $p4->id,
            'status' => 'rejected',
            'rejection_reason' => 'Moyenne du Baccalauréat inférieure au seuil d\'admission requis.',
            'submitted_at' => Carbon::now()->subDays(4),
            'reviewed_at' => Carbon::now()->subDays(3),
        ]);
    }
}
