<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\Course;
use Illuminate\Support\Str;

try {
    echo "Starting course creation debug...\n";
    
    $user = User::where('email', 'lina@gmail.com')->first();
    if (!$user) {
        die("User lina not found\n");
    }
    echo "User found: " . $user->name . " (ID: " . $user->id . ")\n";

    echo "Checking enrollments...\n";
    $count = \Illuminate\Support\Facades\DB::table('course_users')->count();
    echo "Total enrollments: " . $count . "\n";
    
    $users = User::with('enrolledCourses')->get();
    foreach($users as $u) {
        if ($u->enrolledCourses->count() > 0) {
            echo "User " . $u->name . " (" . $u->role->name . ") is enrolled in:\n";
            foreach($u->enrolledCourses as $c) {
                echo "- " . $c->title . "\n";
            }
        }
    }


} catch (\Exception $e) {
    echo "ERROR CATCHED:\n";
    echo $e->getMessage() . "\n";
    echo $e->getTraceAsString() . "\n";
}
