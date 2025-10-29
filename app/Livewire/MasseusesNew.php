<?php

namespace App\Livewire;

use App\Models\Masseuse;
use Livewire\Component;

class MasseusesNew extends Component
{
    public $name;
    public $last_name;
    public $email;
    public $phone;

    protected $rules = [
        'name' => 'required|min:3|max:50',
        'last_name' => 'required|min:3|max:50',
        'email' => 'required|email',
        'phone' => 'required|min:10',
    ];

    public function create()
    {
        $data = $this->validate();

        Masseuse::create([
            'name' => $data['name'],
            'last_name' => $data['last_name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
        ]);

        session()->flash('message', 'Creado con éxito');

        return redirect()->route('masseuses.create');
    }

    public function render()
    {
        return view('livewire.masseuses-new');
    }
}
