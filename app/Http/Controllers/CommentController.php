<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;

class CommentController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'content' => 'required|string',
            'commentable_id' => 'required|integer',
            'commentable_type' => 'required|string'
        ]);

        Comment::create([
            'content' => $request->content,
            'user_id' => auth()->id(),
            'commentable_id' => $request->commentable_id,
            'commentable_type' => $request->commentable_type 
        ]);

        return back()->with('successMsg', 'Commentaire ajouté.');
    }

    public function update(Request $request, Comment $comment)
    {
        if ($comment->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'content' => 'required|string'
        ]);

        $comment->update([
            'content' => $request->content
        ]);

        return back()->with('successMsg', 'Commentaire modifié.');
    }

    public function destroy(Comment $comment)
    {
        $teacherId = $comment->commentable->course ? $comment->commentable->course->teacher_id : $comment->commentable->teacher_id;
        
        if ($comment->user_id !== auth()->id() && $teacherId !== auth()->id()) {
            abort(403);
        }

        $comment->delete();

        return back()->with('successMsg', 'Commentaire supprimé.');
    }
}
