<?php

namespace App\Http\Controllers;

use App\Models\Info;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Workshop;
use App\Models\Program;

class InfoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $infos = Info::all();

        return view('app.info.all', compact('infos'));
    }

    public function show($year, $month)
    {
        
        return view('app.info.show', compact('year', 'month'));
    }


}
