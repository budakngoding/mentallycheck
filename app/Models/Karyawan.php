<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Karyawan extends Model
{
    use SoftDeletes;
    
    protected $fillable = [
        'name',
        'gender',
        'age',
        'education',
        'department',
        'position',
        'masa_kerja',
        'q1',
        'q2',
        'q3',
        'q4',
        'q5',
        'q6',
        'q7',
        'q8',
        'q9',
        'q10',
        'q11',
        'q12',
        'emotional_score',
        'depersonalization_score',
        'personal_achievement_score',
        'total_score',
        'category',
        'interpretation',
        'submitted_at',
    ];
}
