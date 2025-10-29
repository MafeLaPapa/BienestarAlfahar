<?php

namespace App\Http\Controllers;

use App\Models\Masseuse;
use App\Models\Timetable;
use Illuminate\Http\Request;

class TimetableController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Masseuse $masseuse)
    {
        $timetables = Timetable::where('masseuse_id', $masseuse->id)->get();

        return view('app.timetables.timetables', compact('timetables', 'masseuse'));
    }

    public function create(Masseuse $masseuse)
    {
        return view('app.timetables.new', compact('masseuse'));
    }

    public function edit(Timetable $timetables, Masseuse $masseuse)
    {
        return view('app.timetables.edit', compact('timetables', 'masseuse'));
    }
}
