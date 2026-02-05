<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kurikulum extends Model
{
    use HasFactory;

    protected $fillable = [
        'jenjang',
        'deskripsi',
        'fokus_pembelajaran',
        'metode_pembelajaran',
        'jadwal_pelajaran',
        'file_kurikulum',
    ];

    protected $casts = [
        'fokus_pembelajaran' => 'array',
        'jadwal_pelajaran' => 'array',
    ];
}
