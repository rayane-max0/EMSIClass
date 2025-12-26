<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use Illuminate\Http\Request;

class AssignmentController extends Controller
{
    public function index()
    {
        $assignments = Assignment::latest()->get();
        return view('assignments.index', compact('assignments'));
    }

    public function show($id)
    {
        $assignment = Assignment::findOrFail($id);
        return view('assignments.show', compact('assignment'));
    }

    public function create()
    {
        $courses = \App\Models\Course::where('teacher_id', auth()->id())->get();
        return view('assignments.create', compact('courses'));
    }

    public function edit($id)
    {
        $assignment = Assignment::findOrFail($id);
        if ($assignment->course->teacher_id !== auth()->id()) {
            abort(403);
        }
        $courses = \App\Models\Course::where('teacher_id', auth()->id())->get();
        return view('assignments.edit', compact('assignment', 'courses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'course_id' => 'required|exists:courses,id',
            'deadline' => 'required|date',
            'max_grade' => 'required|numeric|min:0',
            'file' => 'nullable|file|max:10240'
        ]);

        $path = null;
        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('assignments', 'public');
        }

        Assignment::create([
            'title' => $request->title,
            'description' => $request->description,
            'course_id' => $request->course_id,
            'deadline' => $request->deadline,
            'max_grade' => $request->max_grade,
            'file' => $path,
        ]);

        return redirect()->route('courses.show', $request->course_id)
            ->with('successMsg', 'TP créé avec succès.');
    }

    public function update(Request $request, $id)
    {
        $assignment = Assignment::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'course_id' => 'required|exists:courses,id',
            'deadline' => 'required|date',
            'max_grade' => 'required|numeric|min:0',
            'file' => 'nullable|file|max:10240'
        ]);

        if ($request->hasFile('file')) {
            $assignment->file = $request->file('file')
                ->store('assignments', 'public');
        }

        $assignment->update($request->except('file'));

        return redirect()->route('courses.show', $assignment->course_id)
            ->with('successMsg', 'TP mis à jour.');
    }

    public function destroy($id)
    {
        $assignment = Assignment::findOrFail($id);
        $assignment->delete();

        return redirect()->route('assignments.index')
            ->with('successMsg', 'TP supprimé.');
    }
}