<?php

namespace App\Livewire;

use App\Models\Program;
use Livewire\Component;

class YogaEdit extends Component
{
    public $program_id;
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

    public function mount(Program $program)
    {
        $this->program_id = $program->id;
        $this->package = $program->package;
        $this->sessions = $program->sessions;
        $this->duration = $program->duration;
        $this->cost = $program->cost;
    }

    public function edit()
    {
        $data = $this->validate();

        $program = Program::find($this->program_id);

        $program->package = $data['package'];
        $program->sessions = $data['sessions'];
        $program->duration = $data['duration'];
        $program->cost = $data['cost'];

        $program->save();

        session()->flash('message', 'Editado con exito');

        return redirect()->route('programs.edit', $program);
    }

    public function render()
    {
        return view('livewire.yoga-edit');
    }
}
