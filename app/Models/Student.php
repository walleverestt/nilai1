<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'nis',
        'name',
        'gender',
        'grade_id',
        'tempat_lahir',
        'tanggal_lahir',
        'foto',
    ];

    public function grade()
    {
        return $this->belongsTo(Grade::class);
    }

    public function scores()
    {
        return $this->hasMany(Score::class, 'id_siswa');
    }
}
