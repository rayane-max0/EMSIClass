<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $profRole = \App\Models\Role::where('name', 'professeur')->first();
        
        // Ensure prof role exists if running standalone
        if (!$profRole) {
             $profRole = \App\Models\Role::create(['name' => 'professeur']);
        }

        \App\Models\User::create([
            'name' => 'Admin (Prof)',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role_id' => $profRole->id,
            'email_verified_at' => now(),
        ]);
    }
}
