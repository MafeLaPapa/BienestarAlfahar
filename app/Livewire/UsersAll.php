<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;

class UsersAll extends Component
{
    public $term;

    protected $listeners = ['termSearch' => 'search'];

    public function search($term)
    {
        $this->term = $term;
    }

    public function delete(User $user)
    {
        $user->delete();

        return redirect()->route('users.index');
    }

    public function render()
    {
        $users = User::when($this->term, function($query){
            $query->where('name', 'LIKE', "%" . $this->term . "%")
            ->orWhere('last_name', 'LIKE', "%" . $this->term . "%")
            ->orWhere('role', 'LIKE', "%" . $this->term . "%");
        })->paginate(10);

        return view('livewire.users-all', compact('users'));
    }
}
