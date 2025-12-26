<?php

namespace App\Http\Controllers;

use App\Models\Resource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ResourceController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'course_id' => 'required|exists:courses,id',
            'file' => 'required|file|max:10240',
        ]);

        $path = $request->file('file')->store('resources', 'public');

        Resource::create([
            'title' => $request->title,
            'course_id' => $request->course_id,
            'user_id' => auth()->id(),
            'file_path' => $path,
        ]);

        return back()->with('successMsg', 'Ressource ajoutée.');
    }

    public function update(Request $request, $id)
    {
        $resource = Resource::findOrFail($id);
        
        $course = \App\Models\Course::findOrFail($resource->course_id);
        if ($course->teacher_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'file' => 'nullable|file|max:10240',
        ]);

        $resource->title = $request->title;

        if ($request->hasFile('file')) {

            if ($resource->file_path && Storage::disk('public')->exists($resource->file_path)) {
                Storage::disk('public')->delete($resource->file_path);
            }

            $resource->file_path = $request->file('file')->store('resources', 'public');
        }

        $resource->save();

        return back()->with('successMsg', 'Ressource mise à jour.');
    }

    public function destroy($id)
    {
        $resource = Resource::findOrFail($id);
        

        $course = \App\Models\Course::findOrFail($resource->course_id);
        if ($course->teacher_id !== auth()->id()) {
            abort(403);
        }


        if ($resource->file_path && Storage::disk('public')->exists($resource->file_path)) {
            Storage::disk('public')->delete($resource->file_path);
        }

        $resource->delete();

        return back()->with('successMsg', 'Ressource supprimée.');
    }
    

}
