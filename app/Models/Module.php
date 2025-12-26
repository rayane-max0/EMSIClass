<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'filiere_id', 'teacher_id'];

    public function filiere()
    {
        return $this->belongsTo(Filiere::class);
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function groupes()
    {
        return $this->belongsToMany(Groupe::class, 'module_groups');
    }

    public function courses()
    {
        return $this->hasMany(Course::class);
    }
}

