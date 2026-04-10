<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Score extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_siswa',
        'id_mapel',
        'id_guru',
        'nilai',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class, 'id_siswa');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class, 'id_mapel');
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'id_guru');
    }
}
