<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\Course;
use App\Models\Assignment;
use Illuminate\Support\Str;

try {
    echo "Starting Assignment creation debug...\n";
    
    $user = User::where('email', 'lina@gmail.com')->first();
    if (!$user) {
        die("User lina not found\n");
    }
    
    // Log in as user to test auth checks if any (although manual script bypasses middleware usually)
    auth()->login($user);
    
    // Find a course for this teacher
    $course = Course::where('teacher_id', $user->id)->first();
    if (!$course) {
        // Create one if missing
        $course = new Course();
        $course->title = "Debug Course for Assignment";
        $course->code = Str::random(5);
        $course->invitation_code = Str::random(8);
        $course->teacher_id = $user->id;
        $course->save();
        echo "Created temp course: " . $course->id . "\n";
    }
    
    echo "Using course ID: " . $course->id . "\n";

    $assignment = new Assignment();
    $assignment->title = "Test TP " . Str::random(5);
    $assignment->description = "Description TP";
    $assignment->course_id = $course->id;
    $assignment->deadline = now()->addDays(7);
    $assignment->max_grade = 20;
    
    echo "Attempting to save assignment...\n";
    $assignment->save();
    echo "Assignment saved successfully! ID: " . $assignment->id . "\n";
    
    // Verify it exists in DB
    $count = Assignment::count();
    echo "Total assignments in DB: " . $count . "\n";

} catch (\Exception $e) {
    echo "ERROR CATCHED:\n";
    echo $e->getMessage() . "\n";
    echo $e->getTraceAsString() . "\n";
}
