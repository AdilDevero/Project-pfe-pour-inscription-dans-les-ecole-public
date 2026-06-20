<?php

namespace Database\Seeders;

use App\Models\Grade;
use Illuminate\Database\Seeder;

class GradeSeeder extends Seeder
{
    public function run(): void
    {
        // Seed for user_id = 3 (Anass Choukri) — matching the screenshot data
        $userId = 3;
        Grade::where('user_id', $userId)->delete();

        $rows = [
            // ── S1-2024 ───────────────────────────────────────────────────────
            ['semestre'=>'S1-2024','annee'=>2024,'numero_module'=>0,'element_pedagogique'=>'Semestre 1 Gestion','note_ss1'=>9.514,'note_ss2'=>10.229,'resultat'=>'VAR','note_finale'=>10.229,'pts_jury'=>null,'is_header'=>true],
            ['semestre'=>'S1-2024','annee'=>2024,'numero_module'=>1,'element_pedagogique'=>'Introduction aux Sciences de gestion','note_ss1'=>7.0,'note_ss2'=>10.0,'resultat'=>'VAR','note_finale'=>10.0,'pts_jury'=>null,'is_header'=>false],
            ['semestre'=>'S1-2024','annee'=>2024,'numero_module'=>2,'element_pedagogique'=>'Microéconomie','note_ss1'=>9.0,'note_ss2'=>null,'resultat'=>'VAR','note_finale'=>9.0,'pts_jury'=>1.0,'is_header'=>false],
            ['semestre'=>'S1-2024','annee'=>2024,'numero_module'=>3,'element_pedagogique'=>'Méthodologie de travail universitaire','note_ss1'=>15.0,'note_ss2'=>null,'resultat'=>'MV','note_finale'=>15.0,'pts_jury'=>null,'is_header'=>false],
            ['semestre'=>'S1-2024','annee'=>2024,'numero_module'=>4,'element_pedagogique'=>'Comptabilité générale 1','note_ss1'=>5.0,'note_ss2'=>null,'resultat'=>'AC','note_finale'=>5.0,'pts_jury'=>null,'is_header'=>false],
            ['semestre'=>'S1-2024','annee'=>2024,'numero_module'=>5,'element_pedagogique'=>'Mathématiques','note_ss1'=>10.0,'note_ss2'=>null,'resultat'=>'MV','note_finale'=>10.0,'pts_jury'=>null,'is_header'=>false],
            ['semestre'=>'S1-2024','annee'=>2024,'numero_module'=>6,'element_pedagogique'=>'Introduction à l\'étude du Droit','note_ss1'=>9.0,'note_ss2'=>3.0,'resultat'=>'VAR','note_finale'=>9.0,'pts_jury'=>1.0,'is_header'=>false],
            ['semestre'=>'S1-2024','annee'=>2024,'numero_module'=>7,'element_pedagogique'=>'Langues étrangères','note_ss1'=>11.6,'note_ss2'=>null,'resultat'=>'V','note_finale'=>11.6,'pts_jury'=>null,'is_header'=>false],

            // ── S2-2024 ───────────────────────────────────────────────────────
            ['semestre'=>'S2-2024','annee'=>2024,'numero_module'=>0,'element_pedagogique'=>'Semestre 2 Gestion','note_ss1'=>4.5,'note_ss2'=>5.99,'resultat'=>'NV','note_finale'=>5.99,'pts_jury'=>null,'is_header'=>true],
            ['semestre'=>'S2-2024','annee'=>2024,'numero_module'=>1,'element_pedagogique'=>'Comptabilité générale 2','note_ss1'=>4.0,'note_ss2'=>6.0,'resultat'=>'NV','note_finale'=>6.0,'pts_jury'=>null,'is_header'=>false],
            ['semestre'=>'S2-2024','annee'=>2024,'numero_module'=>2,'element_pedagogique'=>'Macroéconomie','note_ss1'=>5.0,'note_ss2'=>null,'resultat'=>'NV','note_finale'=>5.0,'pts_jury'=>null,'is_header'=>false],
            ['semestre'=>'S2-2024','annee'=>2024,'numero_module'=>3,'element_pedagogique'=>'Droit des obligations','note_ss1'=>7.0,'note_ss2'=>null,'resultat'=>'VAR','note_finale'=>7.0,'pts_jury'=>null,'is_header'=>false],
            ['semestre'=>'S2-2024','annee'=>2024,'numero_module'=>4,'element_pedagogique'=>'Statistiques','note_ss1'=>3.5,'note_ss2'=>null,'resultat'=>'NV','note_finale'=>3.5,'pts_jury'=>null,'is_header'=>false],
            ['semestre'=>'S2-2024','annee'=>2024,'numero_module'=>5,'element_pedagogique'=>'Informatique de gestion','note_ss1'=>8.0,'note_ss2'=>null,'resultat'=>'VAR','note_finale'=>8.0,'pts_jury'=>null,'is_header'=>false],
            ['semestre'=>'S2-2024','annee'=>2024,'numero_module'=>6,'element_pedagogique'=>'Langue et communication','note_ss1'=>6.5,'note_ss2'=>null,'resultat'=>'NV','note_finale'=>6.5,'pts_jury'=>null,'is_header'=>false],
        ];

        foreach ($rows as $row) {
            Grade::create(['user_id' => $userId] + $row);
        }
    }
}