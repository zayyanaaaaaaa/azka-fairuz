<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EducationLevel extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'image',
        'curriculum',
        'subjects',
        'extracurriculars',
        'learning_focus',
        'learning_method',
        'graduate_competencies',
        'curriculum_file',
        'fokus_pembelajaran',
        'jadwal_pelajaran',
        'file_kurikulum',
        'order',
    ];

    protected $casts = [
        'subjects' => 'array',
        'extracurriculars' => 'array',
        'fokus_pembelajaran' => 'array',
        'jadwal_pelajaran' => 'array',
    ];
}
