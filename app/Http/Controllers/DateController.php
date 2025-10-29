<?php

namespace App\Http\Controllers;

use App\Models\Date;
use App\Models\Massage;
use App\Models\Masseuse;
use Illuminate\Http\Request;

class DateController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $dates = Date::all();

        return view('app.dates.all', compact('dates'));
    }

    public function create()
    {
        $masseuses = Masseuse::all();
        $massages = Massage::all();
        return view('app.dates.new', compact('massages', 'masseuses'));
    }

    public function show(Date $date)
    {
        return view('app.dates.show', compact('date'));
    }

    public function edit(Date $date)
    {
        $masseuses = Masseuse::all();
        $massages = Massage::all();
        return view('app.dates.edit', compact('date', 'massages', 'masseuses'));
    }
}
