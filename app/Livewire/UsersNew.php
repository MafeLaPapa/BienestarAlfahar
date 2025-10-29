<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;

class UsersNew extends Component
{
    public $name;
    public $last_name;
    public $email;
    public $role;
    public $password;

    protected $rules = [
        'name' => 'required|max:30|min:3',
        'last_name' => 'required|max:255',
        'email' => 'required|unique:users|email|max:60',
        'role' => 'required',
        'password' => 'required|confirmed|min:5|max:15',
    ];

    public function create()
    {
        $data = $this->validate();

        User::create([
            'name' => $data['name'],
            'last_name' => $data['last_name'],
            'email' => $data['email'],
            'role' => $data['role'],
            'password' => $data['password'],
        ]);

        session()->flash('message', 'Creado con éxito');

        return redirect()->route('register');
    }

    public function render()
    {
        return view('livewire.users-new');
    }
}
