<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Course;

class PostController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'content' => 'required|string',
            'course_id' => 'required|exists:courses,id'
        ]);


        $course = Course::findOrFail($request->course_id);
        if (!$course->students->contains(auth()->id()) && $course->teacher_id !== auth()->id()) {
            abort(403);
        }

        Post::create([
            'content' => $request->content,
            'course_id' => $request->course_id,
            'user_id' => auth()->id()
        ]);

        return back()->with('successMsg', 'Post publié.');
    }

    public function destroy($id)
    {
        $post = Post::findOrFail($id);
        

        if ($post->user_id !== auth()->id() && $post->course->teacher_id !== auth()->id()) {
            abort(403);
        }

        $post->delete();

        return back()->with('successMsg', 'Post supprimé.');
    }
}
