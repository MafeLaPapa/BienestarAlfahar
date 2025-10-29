<?php

namespace App\Livewire;

use App\Models\Program;
use Livewire\Component;

class YogaNew extends Component
{
    public $package;
    public $sessions;
    public $duration;
    public $cost;

    protected $rules = [
        'package' => 'required|min:3|max:30',
        'sessions' => 'required|min:1|max:10|integer',
        'duration' => 'required',
        'cost' => 'required',
    ];

    public function create()
    {
        $data = $this->validate();

        Program::create([
            'package' => $data['package'],
            'sessions' => $data['sessions'],
            'duration' => $data['duration'],
            'cost' => $data['cost'],
        ]);

        session()->flash('message', 'Creado con exito');

        return redirect()->route('programs.create');
    }

    public function render()
    {
        return view('livewire.yoga-new');
    }
}
