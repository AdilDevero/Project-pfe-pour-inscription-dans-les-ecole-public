<?php

namespace App\Http\Controllers;

use App\Models\DocumentRequest;
use App\Models\Grade;
use App\Models\Absence;
use App\Models\EnrollmentApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatController extends Controller
{
    /**
     * Handle incoming chatbot message.
     */
    public function handle(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $userMessage = $request->input('message');
        $user = Auth::user();

        // 1. Gather student context if authenticated
        $context = $this->getStudentContext($user);

        // 2. Try Gemini API if key is available
        $apiKey = env('GEMINI_API_KEY') ?: config('services.gemini.key');
        if ($apiKey) {
            try {
                $response = $this->callGemini($userMessage, $context, $apiKey);
                if ($response) {
                    return response()->json([
                        'reply' => $response,
                        'source' => 'gemini'
                    ]);
                }
            } catch (\Exception $e) {
                Log::error('Gemini API Error: ' . $e->getMessage());
                // Fallback to local rule engine on failure
            }
        }

        // 3. Fallback: Intelligent Keyword Rule Engine (French & Arabic dialect/Derija)
        $reply = $this->fallbackRuleEngine($userMessage, $context);

        return response()->json([
            'reply' => $reply,
            'source' => 'rule_engine'
        ]);
    }

    /**
     * Gather database information about the logged-in student.
     */
    private function getStudentContext($user)
    {
        if (!$user) {
            return [
                'name' => 'Visiteur',
                'authenticated' => false,
            ];
        }

        $profile = $user->studentProfile;
        
        // Grades
        $grades = Grade::where('user_id', $user->id)->where('is_header', false)->get();
        $gradesText = [];
        foreach ($grades as $g) {
            $gradesText[] = "{$g->element_pedagogique} ({$g->semestre}) : SS1=" . ($g->note_ss1 ?? 'N/A') . ", SS2=" . ($g->note_ss2 ?? 'N/A') . ", Finale=" . ($g->note_finale ?? 'N/A') . " [{$g->resultat}]";
        }

        // Absences
        $absences = Absence::where('user_id', $user->id)->get();
        $totalAbsences = $absences->count();
        $unjustifiedCount = $absences->where('status', 'unjustified')->count();
        $justifiedCount = $absences->where('status', 'justified')->count();

        // Enrollment application status
        $app = $profile ? EnrollmentApplication::where('student_profile_id', $profile->id)->latest()->first() : null;
        $appStatusText = $app ? $app->status : 'Aucun dossier';

        // Document requests
        $docRequests = DocumentRequest::where('user_id', $user->id)->get();
        $docReqText = [];
        foreach ($docRequests as $r) {
            $docReqText[] = "Type: {$r->document_type}, Statut: {$r->status}" . ($r->ready_at ? " (Prêt le " . $r->ready_at->format('d/m/Y') . ")" : "");
        }

        return [
            'name' => $user->name,
            'authenticated' => true,
            'role' => $user->role,
            'bac_track' => $profile ? $profile->chosen_track : 'N/A',
            'app_status' => $appStatusText,
            'grades' => $gradesText,
            'absences' => [
                'total' => $totalAbsences,
                'justified' => $justifiedCount,
                'unjustified' => $unjustifiedCount,
            ],
            'document_requests' => $docReqText,
        ];
    }

    /**
     * Make a request to Google Gemini API.
     */
    private function callGemini($message, $context, $apiKey)
    {
        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=" . $apiKey;

        // Context to guide the system
        $systemInstructions = "Tu es l'assistant IA de scolarité du Lycée Mohamed El Kaghat. Ton rôle est d'aider les élèves avec leurs démarches administratives, de les guider et de répondre à leurs questions sur la préinscription, les absences, les notes et les documents scolaires.\n";
        
        if ($context['authenticated']) {
            $systemInstructions .= "Voici les informations en temps réel sur l'élève connecté :\n";
            $systemInstructions .= "- Nom : " . $context['name'] . "\n";
            $systemInstructions .= "- Statut dossier inscription : " . $context['app_status'] . "\n";
            $systemInstructions .= "- Absences : Total = " . $context['absences']['total'] . " (Justifiées = " . $context['absences']['justified'] . ", Non justifiées = " . $context['absences']['unjustified'] . ")\n";
            if (!empty($context['grades'])) {
                $systemInstructions .= "- Notes :\n  * " . implode("\n  * ", $context['grades']) . "\n";
            }
            if (!empty($context['document_requests'])) {
                $systemInstructions .= "- Demandes de documents :\n  * " . implode("\n  * ", $context['document_requests']) . "\n";
            }
        } else {
            $systemInstructions .= "L'utilisateur n'est pas connecté. Donne des informations générales sur les inscriptions et conseille de se connecter.\n";
        }
        
        $systemInstructions .= "\nRéponds poliment, de façon claire et concise en français. Évite les réponses trop longues.";

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->post($url, [
            'contents' => [
                [
                    'role' => 'user',
                    'parts' => [
                        ['text' => $systemInstructions . "\n\nMessage de l'étudiant : " . $message]
                    ]
                ]
            ],
            'generationConfig' => [
                'maxOutputTokens' => 400,
                'temperature' => 0.5,
            ]
        ]);

        if ($response->successful()) {
            $data = $response->json();
            return $data['candidates'][0]['content']['parts'][0]['text'] ?? null;
        }

        return null;
    }

    /**
     * A local NLP/Rules engine if Gemini is not configured or fails.
     */
    private function fallbackRuleEngine($message, $context)
    {
        $msg = mb_strtolower($message);
        $name = $context['name'] ?? 'Élève';

        // 1. GREETINGS
        if ($this->matchesAny($msg, ['bonjour', 'salut', 'salam', 'hello', 'hi', 'hey', 'assistant', 'aide'])) {
            return "Bonjour {$name} ! Je suis l'assistant administratif du Lycée Mohamed El Kaghat. Je peux vous guider pour vos inscriptions, vos absences, vos notes ou vos demandes de documents scolaires. Comment puis-je vous aider aujourd'hui ?";
        }

        // 2. ENROLLMENT / INSCRIPTION
        if ($this->matchesAny($msg, ['inscription', 'inscriptions', 'préinscription', 'préinscriptions', 'inscrire', 'dossier', 'dossiers', 'candidat', 'candidats'])) {
            if ($context['authenticated']) {
                $status = $context['app_status'] ?? 'aucun';
                $statusText = '';
                switch ($status) {
                    case 'pending':
                        $statusText = "votre dossier de préinscription est actuellement **En cours de traitement** par l'administration.";
                        break;
                    case 'validated':
                        $statusText = "félicitations ! Votre dossier a été **Validé**. Vous pouvez télécharger votre reçu de préinscription.";
                        break;
                    case 'rejected':
                        $statusText = "votre dossier a été **Rejeté**. Veuillez vérifier les remarques de l'administrateur pour soumettre à nouveau.";
                        break;
                    case 'waiting_list':
                        $statusText = "vous êtes sur **Liste d'attente**. L'administration vous contactera en cas de place disponible.";
                        break;
                    default:
                        $statusText = "vous n'avez pas encore déposé de dossier de préinscription. Veuillez vous rendre sur l'onglet 'S'inscrire / Préinscription'.";
                }
                return "Bonjour {$name}, " . $statusText . " Pour soumettre ou modifier des documents scolaires (Photo, CIN, Acte de naissance), allez sur l'onglet 'Préinscription' de votre espace.";
            }
            return "Pour vous inscrire au Lycée Mohamed El Kaghat, veuillez créer un compte élève, remplir le formulaire de préinscription et joindre les fichiers requis (Photo d'identité, copie de la CIN, extrait d'acte de naissance et relevés de notes).";
        }

        // 3. GRADES / NOTES
        if ($this->matchesAny($msg, ['note', 'notes', 'grade', 'grades', 'bulletin', 'bulletins', 'moyenne', 'moyennes', 'ss1', 'ss2', 'examen', 'examens'])) {
            if ($context['authenticated']) {
                if (empty($context['grades'])) {
                    return "Bonjour {$name}, aucune note n'est encore saisie dans votre dossier pour le moment. Dès que l'administration aura publié vos résultats, vous pourrez les voir dans votre espace étudiant ou sur mobile.";
                }
                $gradesSummary = implode("\n", array_slice($context['grades'], 0, 4));
                $count = count($context['grades']);
                $extra = $count > 4 ? "\n*(et " . ($count - 4) . " autres éléments...)*" : "";
                return "Voici un aperçu de vos notes actuelles, {$name} :\n\n{$gradesSummary}{$extra}\n\nVous pouvez consulter l'ensemble de vos relevés de notes par semestre sur votre application mobile ou sur l'onglet dédié.";
            }
            return "Les étudiants peuvent consulter leurs notes d'examens (SS1, SS2, Note finale et mentions) directement depuis leur espace personnel web ou leur application mobile après s'être connectés.";
        }

        // 4. ABSENCES
        if ($this->matchesAny($msg, ['absence', 'absences', 'absent', 'absents', 'justif', 'justificatif', 'justificatifs', 'certificat', 'certificats', 'malade', 'malades'])) {
            if ($context['authenticated']) {
                $abs = $context['absences'];
                if ($abs['total'] == 0) {
                    return "Excellente nouvelle {$name} ! Vous n'avez aucune absence enregistrée cette année.";
                }
                return "Bonjour {$name}, vous avez un total de **{$abs['total']} absence(s)** enregistrée(s) :\n- Justifiées : **{$abs['justified']}**\n- Non justifiées : **{$abs['unjustified']}**\n\n*Rappel :* En cas d'absence, vous devez soumettre un justificatif (certificat médical ou autre) sous 48h. Vous pouvez le téléverser directement depuis l'application mobile en prenant en photo votre certificat.";
            }
            return "En cas d'absence, l'élève doit soumettre une pièce justificative à l'administration dans un délai de 48 heures sous peine d'avoir une absence non justifiée. La justification peut être téléversée sur le portail ou via l'application mobile.";
        }

        // 5. DOCUMENT REQUEST / ATTESTATION
        if ($this->matchesAny($msg, ['document', 'documents', 'attestation', 'attestations', 'relevé', 'relevés', 'demande', 'demandes', 'papier', 'papiers'])) {
            if ($context['authenticated']) {
                $reqs = $context['document_requests'];
                $reqsCount = count($reqs);
                $statusMsg = "";
                if ($reqsCount > 0) {
                    $statusMsg = "\nVos demandes en cours :\n- " . implode("\n- ", array_slice($reqs, 0, 3));
                }
                return "Bonjour {$name}, vous pouvez commander des documents administratifs (Attestation de scolarité ou Relevé de notes) directement depuis votre application mobile.{$statusMsg}\n\nUne fois le statut marqué comme **Prêt (Ready)**, vous pourrez le récupérer au secrétariat de l'établissement.";
            }
            return "Pour demander une attestation de scolarité ou un relevé de notes officiel, veuillez vous connecter à votre espace personnel étudiant sur l'application mobile et faire une demande de document.";
        }

        // 6. TIMETABLE / PLANNING
        if ($this->matchesAny($msg, ['planning', 'plannings', 'emploi', 'emplois', 'cours', 'horaire', 'horaires', 'calendrier', 'calendriers'])) {
            return "Votre emploi du temps (matières, salles, professeurs et créneaux horaires) est accessible en temps réel sur la page d'accueil de votre application mobile, ou affiché au niveau de l'établissement.";
        }

        // 7. CONVOCATION
        if ($this->matchesAny($msg, ['convocation', 'convocations', 'salle', 'salles', 'examen', 'examens'])) {
            return "Les convocations pour les examens de fin de semestre sont générées automatiquement par l'administration. Dès qu'elles sont disponibles, vous recevrez une notification pour les télécharger au format PDF sur votre application.";
        }

        // DEFAULT FALLBACK
        return "Je comprends. Je peux vous guider sur les sujets suivants :\n"
            . "1. 📝 **Préinscription & Inscriptions** (comment déposer son dossier et pièces requises).\n"
            . "2. 📊 **Suivi des Notes** (SS1, SS2, notes finales).\n"
            . "3. 📅 **Gestion des Absences** (comment justifier une absence avec certificat).\n"
            . "4. 📄 **Demandes de Documents** (attestations et relevés de notes).\n\n"
            . "N'hésitez pas à me poser une question précise sur l'un de ces thèmes !";
    }

    /**
     * Check if the user message contains any of the keywords as distinct words.
     */
    private function matchesAny($message, array $keywords)
    {
        foreach ($keywords as $kw) {
            $pattern = '/\b' . preg_quote($kw, '/') . '\b/iu';
            if (preg_match($pattern, $message)) {
                return true;
            }
        }
        return false;
    }
}
