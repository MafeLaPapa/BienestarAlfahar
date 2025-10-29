<?php

namespace App\Livewire;

use App\Models\Massage;
use Livewire\Component;

class MassagesNew extends Component
{
    public $name;
    public $description;
    public $duration;
    public $cost;

    protected $rules = [
        'name' => 'required|min:3|max:30',
        'description' => 'required|min:3|max:255',
        'duration' => 'required',
        'cost' => 'required',
    ];

    public function create()
    {
        $data = $this->validate();

        Massage::create([
            'name' => $data['name'],
            'description' => $data['description'],
            'duration' => $data['duration'],
            'cost' => $data['cost'],
        ]);

        session()->flash('message', 'Creado con éxito');

        return redirect()->route('massages.create');
    }

    public function render()
    {
        return view('livewire.massages-new');
    }
}
