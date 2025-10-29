<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\Http\Request;

class ProgramController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $programs = Program::all();

        return view('app.yoga.all', compact('programs'));
    }

    public function create()
    {
        return view('app.yoga.new');
    }

    public function show(Program $program)
    {
        return view('app.yoga.show', compact('program'));
    }

    public function edit(Program $program)
    {
        return view('app.yoga.edit', compact('program'));
    }
}
