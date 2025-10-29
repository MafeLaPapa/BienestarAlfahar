<?php

namespace App\Http\Controllers;

use App\Models\Masseuse;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $masseuses = Masseuse::with('timetables')->get();

        return view('app.timetables.home', compact('masseuses'));
    }
}
