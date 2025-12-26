<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Module;
use App\Models\User;

class CourseController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        if ($user->role->name === 'professeur') {
            $courses = $user->taughtCourses;
        } else {
            $courses = $user->enrolledCourses;
        }

        return view('courses.index', compact('courses'));
    }

    public function create()
    {

        $modules = Module::all();
        return view('courses.create', compact('modules'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',

            'file' => 'nullable|file|mimes:pdf,doc,docx,zip',
        ]);

        $course = new Course();
        $course->title = $request->title;
        $course->description = $request->description;

        $course->code = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::random(6)); 
        $course->invitation_code = \Illuminate\Support\Str::random(8);

        $course->module_id = $request->module_id ?: null;
        $course->teacher_id = auth()->id();

        if ($request->file('file')) {
            $course->file = $request->file('file')->store('uploads','public');
        }

        $course->save();

        return redirect()->route('courses.index')->with('successMsg','Cours créé avec succès. Code invitation: ' . $course->invitation_code);
    }

    public function show($id)
    {
        $course = Course::with([
            'posts.user', 
            'posts.comments.user', 
            'resources',
            'assignments',
            'students'
        ])->findOrFail($id);
        
        return view('courses.show', compact('course'));
    }

    public function joinForm()
    {
        return view('courses.join');
    }

    public function join(Request $request)
    {
        $request->validate([
            'invitation_code' => 'required|string|exists:courses,invitation_code'
        ]);

        $course = Course::where('invitation_code', $request->invitation_code)->first();
        

        if ($course->students()->where('user_id', auth()->id())->exists()) {
             return back()->withErrors(['invitation_code' => 'Vous êtes déjà inscrit à ce cours.']);
        }

        $course->students()->attach(auth()->id());

        return redirect()->route('courses.show', $course->id)->with('successMsg', 'Vous avez rejoint le cours.');
    }

    public function edit($id)
    {
        $course = Course::findOrFail($id);
        
        if ($course->teacher_id !== auth()->id()) {
            abort(403);
        }

        $modules = Module::all();
        return view('courses.edit', compact('course', 'modules')); 
    }

    public function update(Request $request, $id)
    {
        $course = Course::findOrFail($id);

        if ($course->teacher_id !== auth()->id()) {
            abort(403);
        }

        $course->title = $request->input('title');
        $course->description = $request->input('description');
        $course->module_id = $request->input('module_id') ?: null;
        
        if ($request->file('file')) {
            $course->file = $request->file('file')->store('uploads','public');
        }

        $course->save();

        return redirect()->route('courses.index')->with('successMsg','Cours mis à jour.');
    }

    public function destroy($id)
    {
        $course = Course::findOrFail($id);
         if ($course->teacher_id !== auth()->id()) {
            abort(403);
        }
        $course->delete();
        return redirect()->route('courses.index')->with('successMsg','Cours supprimé.');
    }
}
