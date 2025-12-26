<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\SubmissionController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\FiliereController;
use App\Http\Controllers\GroupeController;
use App\Http\Controllers\ResourceController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $user = auth()->user();
    if ($user->role->name === 'professeur') {
        $courses = $user->taughtCourses;
    } else {
        $courses = $user->enrolledCourses;
    }
    return view('dashboard', compact('courses'));
})->middleware(['auth', 'verified'])->name('dashboard');


    Route::get('courses/join', [CourseController::class, 'joinForm'])->middleware('auth')->name('courses.joinForm');
    Route::post('courses/join', [CourseController::class, 'join'])->middleware('auth')->name('courses.join');

    Route::resource('courses', CourseController::class);
    Route::resource('submissions', SubmissionController::class);

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:professeur'])->group(function () {
    Route::get('courses/create', [CourseController::class, 'create'])->name('courses.create');
    Route::post('courses', [CourseController::class, 'store'])->name('courses.store');
    Route::get('courses/{course}/edit', [CourseController::class, 'edit'])->name('courses.edit');
    Route::put('courses/{course}', [CourseController::class, 'update'])->name('courses.update');
    Route::delete('courses/{course}', [CourseController::class, 'destroy'])->name('courses.destroy');
    
    Route::resource('assignments', AssignmentController::class)->except(['index', 'show']);
    
    Route::resource('filieres', FiliereController::class);
    Route::resource('groupes', GroupeController::class);
    Route::resource('modules', ModuleController::class);
});

Route::middleware(['auth', 'role:etudiant'])->group(function () {
});

Route::middleware(['auth'])->group(function () {
    Route::get('courses', [CourseController::class, 'index'])->name('courses.index');
    Route::get('courses/{course}', [CourseController::class, 'show'])->name('courses.show');
    
    Route::post('posts', [App\Http\Controllers\PostController::class, 'store'])->name('posts.store');
    Route::delete('posts/{post}', [App\Http\Controllers\PostController::class, 'destroy'])->name('posts.destroy');
    Route::post('comments', [App\Http\Controllers\CommentController::class, 'store'])->name('comments.store');
    Route::patch('comments/{comment}', [App\Http\Controllers\CommentController::class, 'update'])->name('comments.update');
    Route::delete('comments/{comment}', [App\Http\Controllers\CommentController::class, 'destroy'])->name('comments.destroy');

    Route::resource('assignments', AssignmentController::class)->only(['index', 'show']);
    Route::get('assignments/{assignment}/submissions', [SubmissionController::class, 'assignmentSubmissions'])->name('assignments.submissions');
    Route::post('submissions/{submission}/grade', [SubmissionController::class, 'grade'])->name('submissions.grade');
    Route::resource('course-resources', ResourceController::class)->only(['store', 'update', 'destroy'])->names([
        'store' => 'resources.store',
        'update' => 'resources.update',
        'destroy' => 'resources.destroy',
    ]);
});

require __DIR__.'/auth.php';
