<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;

class UsersShow extends Component
{
    public $name;
    public $last_name;
    public $email;
    public $role;
    public $password;

    public function mount(User $user)
    {
        $this->name = $user->name;
        $this->last_name = $user->last_name;
        $this->email = $user->email;
        $this->role = $user->role;
    }

    public function render()
    {
        return view('livewire.users-show');
    }
}
