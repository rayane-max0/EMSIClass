<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\Course;

$user = User::where('email', 'lina@gmail.com')->first();
echo "User: " . $user->name . " (ID: " . $user->id . ", Role: " . $user->role->name . ")\n";

$courses = Course::where('teacher_id', $user->id)->get();
echo "Courses found directly via DB query: " . $courses->count() . "\n";
foreach($courses as $c) {
    echo "- " . $c->title . " (Teacher ID: " . $c->teacher_id . ")\n";
}

$taught = $user->taughtCourses;
echo "Courses via taughtCourses relationship: " . $taught->count() . "\n";

$allCourses = Course::all();
echo "Total courses in DB: " . $allCourses->count() . "\n";
foreach($allCourses as $c) {
    echo "- " . $c->title . " (Teacher ID: " . $c->teacher_id . ")\n";
}
