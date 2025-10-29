<?php

namespace App\Livewire;

use App\Models\Program;
use Livewire\Component;

class YogaShow extends Component
{
    public $program_id;
    public $package;
    public $sessions;
    public $duration;
    public $cost;

    public function mount(Program $program)
    {
        $this->program_id = $program;
        $this->package = $program->package;
        $this->sessions = $program->sessions;
        $this->duration = $program->duration;
        $this->cost = $program->cost;
    }

    public function render()
    {
        return view('livewire.yoga-show');
    }
}
