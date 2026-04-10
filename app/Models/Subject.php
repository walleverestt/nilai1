<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_mapel',
        'sks',
    ];

    public function teachers()
    {
        return $this->belongsToMany(Teacher::class, 'subject_teachers');
    }

    public function scores()
    {
        return $this->hasMany(Score::class, 'id_mapel');
    }
}
