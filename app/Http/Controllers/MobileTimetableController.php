<?php
namespace App\Http\Controllers;
use App\Models\ClassAssignment;
use App\Models\Timetable;
use Illuminate\Http\Request;

class MobileTimetableController extends Controller
{
    /**
     * GET /api/mobile/timetable
     * Returns the timetable for the authenticated student's class.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        // Find the student class assignment
        $assignment = ClassAssignment::where('user_id', $user->id)->first();

        if (!$assignment) {
            return response()->json([
                'success'  => true,
                'class'    => null,
                'year'     => null,
                'entries'  => [],
                'message'  => 'Aucune classe assignée pour cet étudiant.',
            ]);
        }

        $entries = Timetable::where('class_name', $assignment->class_name)
            ->where('academic_year', $assignment->academic_year)
            ->orderByRaw("FIELD(day_of_week,'Lundi','Mardi','Mercredi','Jeudi','Vendredi','Samedi','Dimanche')")
            ->orderBy('start_time')
            ->get(['id','day_of_week','start_time','end_time','subject','teacher_name','room']);

        return response()->json([
            'success' => true,
            'class'   => $assignment->class_name,
            'year'    => $assignment->academic_year,
            'track'   => $assignment->track,
            'entries' => $entries,
        ]);
    }
}