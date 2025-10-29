<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $users = User::all();

        return view('app.user.all', compact('users'));
    }

    public function create()
    {
        return view('app.user.new');
    }

    public function show(User $user)
    {
        return view('app.user.show', compact('user'));
    }
}
