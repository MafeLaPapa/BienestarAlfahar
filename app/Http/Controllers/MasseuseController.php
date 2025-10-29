<?php

namespace App\Http\Controllers;

use App\Models\Masseuse;
use Illuminate\Http\Request;

class MasseuseController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $masseuses = Masseuse::all();

        return view('app.masseuse.all', compact('masseuses'));
    }

    public function create()
    {
        return view('app.masseuse.new');
    }

    public function show(Masseuse $masseuse)
    {
        return view('app.masseuse.show', compact('masseuse'));
    }

    public function edit(Masseuse $masseuse)
    {
        return view('app.masseuse.edit', compact('masseuse'));
    }
}
