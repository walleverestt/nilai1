<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use HasFactory;

    protected $fillable = [
        'nip',
        'nama',
        'jk',
        'tempat_lahir',
        'tanggal_lahir',
        'telepon',
        'foto',
    ];

    public function grades()
    {
        return $this->belongsToMany(Grade::class, 'grade_teachers');
    }

    public function subjects()
    {
        return $this->belongsToMany(Subject::class, 'subject_teachers');
    }

    public function scores()
    {
        return $this->hasMany(Score::class, 'id_guru');
    }
}
