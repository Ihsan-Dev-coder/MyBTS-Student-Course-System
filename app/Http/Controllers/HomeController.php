<?php

namespace App\Http\Controllers;

use App\Models\Teacher;

class HomeController extends Controller
{
    public function index()
    {
        $teachers = Teacher::all();
        return view('home', compact('teachers'));
    }
}