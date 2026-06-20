<?php

namespace App\Http\Controllers;

use App\Models\EnrollmentApplication;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Dynamic counts from DB
        $validatedCount = EnrollmentApplication::where('status', 'validated')->count();
        $totalStudents = 1200 + $validatedCount; // Base high school student count
        
        $announcements = [
            [
                'title' => 'Préinscription en ligne pour l\'année 2026/2027',
                'date' => '10 Juin 2026',
                'category' => 'Admission',
                'excerpt' => 'Ouverture du portail d\'inscription pour les élèves admis au Tronc Commun et en 1ère année du Baccalauréat. Remplissez le formulaire en ligne.',
                'link' => '#',
            ],
            [
                'title' => 'Rentrée scolaire & Distribution des manuels',
                'date' => '05 Juin 2026',
                'category' => 'Rentrée',
                'excerpt' => 'Le calendrier de la rentrée scolaire 2026/2027 ainsi que le planning de distribution des manuels scolaires seront affichés prochainement.',
                'link' => '#',
            ],
            [
                'title' => 'Activation des comptes Massar (Moutamadris)',
                'date' => '28 Mai 2026',
                'category' => 'Massar',
                'excerpt' => 'Les nouveaux élèves peuvent dès à présent activer leur compte Massar pour suivre leurs notes et leur orientation scolaire.',
                'link' => '#',
            ]
        ];

        return view('home', compact('totalStudents', 'announcements'));
    }
}
