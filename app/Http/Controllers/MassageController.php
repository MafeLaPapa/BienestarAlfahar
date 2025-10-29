<?php

namespace App\Http\Controllers;

use App\Models\Massage;
use Illuminate\Http\Request;

class MassageController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $massages = Massage::all();

        return view('app.massages.all', compact('massages'));
    }

    public function create()
    {
        return view('app.massages.new');
    }

    public function show(Massage $massage)
    {
        return view('app.massages.show', compact('massage'));
    }

    public function edit(Massage $massage)
    {
        return view('app.massages.edit', compact('massage'));
    }
}
