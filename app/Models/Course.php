<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'description', 'code', 'invitation_code', 'module_id', 'teacher_id', 'file'];

    public function module()
    {
        return $this->belongsTo(Module::class);
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function students()
    {
        return $this->belongsToMany(User::class, 'course_users');
    }

    public function assignments()
    {
        return $this->hasMany(Assignment::class);
    }

    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    public function resources()
    {
        return $this->hasMany(Resource::class);
    }
}

