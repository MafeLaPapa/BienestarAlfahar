<?php

namespace App\Livewire;

use App\Models\Massage;
use Livewire\Component;

class MassagesShow extends Component
{
    public $massage_id;
    public $name;
    public $description;
    public $duration;
    public $cost;
    
    public function mount(Massage $massage)
    {
        $this->massage_id = $massage;
        $this->name = $massage->name;
        $this->description = $massage->description;
        $this->duration = $massage->duration;
        $this->cost = $massage->cost;
    }

    public function render()
    {
        return view('livewire.massages-show');
    }
}
