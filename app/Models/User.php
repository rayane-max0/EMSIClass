<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;
    public function groupes()
{
    return $this->belongsToMany(Groupe::class, 'user_groupe');
}

    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function cours()
    {
        return $this->hasMany(Course::class);
    }

    public function isAdmin()
    {
        return $this->role->name === 'admin';
    }

    public function isProfesseur()
    {
        return $this->role->name === 'professeur';
    }

    public function isEtudiant()
    {
        return $this->role->name === 'etudiant';
    }

    public function modules()
    {
        return $this->hasMany(Module::class, 'teacher_id');
    }

    public function taughtCourses()
    {
        return $this->hasMany(Course::class, 'teacher_id');
    }

    public function enrolledCourses()
    {
        return $this->belongsToMany(Course::class, 'course_users');
    }

    public function submissions()
    {
        return $this->hasMany(Submission::class, 'student_id');
    }
}