<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function home() {

        $teacher = Teacher::inRandomOrder()->first();

        return view('home', compact('teacher'));
    }
}
