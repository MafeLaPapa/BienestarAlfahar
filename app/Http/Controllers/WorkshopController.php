<?php

namespace App\Http\Controllers;

use App\Models\Program;
use App\Models\Workshop;
use Illuminate\Http\Request;

class WorkshopController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $workshops = Workshop::all();

        return view('app.workshop.all', compact('workshops'));
    }

    public function create()
    {
        $programs = Program::all();
        return view('app.workshop.new', compact('programs'));
    }

    public function show(Workshop $workshop)
    {
        return view('app.workshop.show', compact('workshop'));
    }

    public function edit(Workshop $workshop)
    {
        $programs = Program::all();
        return view('app.workshop.edit', compact('workshop', 'programs'));
    }
}
