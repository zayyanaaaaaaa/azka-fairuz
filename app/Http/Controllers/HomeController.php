<?php

namespace App\Http\Controllers;

use App\Models\EducationLevel;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('home');
    }

    public function showJenjang($jenjang)
    {
        $educationLevel = EducationLevel::where('name', strtoupper($jenjang))->firstOrFail();
        return view('education-level-detail', ['educationLevel' => $educationLevel]);
    }

    public function showEducationLevel(EducationLevel $educationLevel)
    {
        return view('education-level-detail', ['educationLevel' => $educationLevel]);
    }
}
