<?php

namespace App\Http\Controllers;


use App\Models\Submission;
use App\Models\Assignment;
use Illuminate\Http\Request;


use Illuminate\Support\Facades\Auth;

class SubmissionController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        if ($user->role->name === 'etudiant') {
            $submissions = Submission::where('student_id', $user->id)
                ->with('assignment.course')
                ->latest()
                ->get();
        } else {

            $submissions = Submission::whereHas('assignment.course', function($query) use ($user) {
                $query->where('teacher_id', $user->id);
            })->with(['student', 'assignment.course'])
              ->latest()
              ->get();
        }

        return view('submissions.index', compact('submissions'));
    }

    public function assignmentSubmissions($assignmentId)
    {
        $assignment = Assignment::with('course')->findOrFail($assignmentId);
        

        if ($assignment->course->teacher_id !== auth()->id()) {
            abort(403);
        }

        $submissions = Submission::where('assignment_id', $assignmentId)
            ->with('student')
            ->latest()
            ->get();

        return view('submissions.index_professor', compact('submissions', 'assignment'));
    }

    public function grade(Request $request, Submission $submission)
    {

        if ($submission->assignment->course->teacher_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'grade' => 'required|numeric|min:0|max:' . $submission->assignment->max_grade,
        ]);

        $submission->update([
            'grade' => $request->grade
        ]);

        return back()->with('successMsg', 'Note enregistrée avec succès.');
    }

    public function create($assignmentId)
    {
        $assignment = Assignment::find($assignmentId);
        return view('submissions.create', compact('assignment'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'assignment_id' => 'required|exists:assignments,id',
            'file' => 'required|file'
        ]);

        $assignment = Assignment::find($request->assignment_id);

        $submittedAt = now();
        $grade = null;

        if ($submittedAt->gt($assignment->deadline)) {
            $grade = 0;
        }

        Submission::create([
            'assignment_id' => $assignment->id,
            'student_id' => Auth::id(),
            'file' => $request->file('file')->store('submissions','public'),
            'submitted_at' => $submittedAt,
            'grade' => $grade
        ]);

        return redirect()->back()->with('successMsg','TP soumis avec succès.');
    }

    public function show($id)
    {
        $submission = Submission::with(['assignment.course', 'student'])->findOrFail($id);
        return view('submissions.show', compact('submission'));
    }

    public function destroy($id)
    {
        $submission = Submission::findOrFail($id);
        $submission->delete();
        return redirect()->back()->with('successMsg','Soumission supprimée.');
    }
}
