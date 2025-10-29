<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Workshop;

class WorkshopsShow extends Component
{
    public $workshop_id;
    public $name;
    public $last_name;
    public $document_type;
    public $document;
    public $email;
    public $phone;
    public $program_id;

    public function mount(Workshop $workshop)
    {
        $this->workshop_id = $workshop;
        $this->name = $workshop->name;
        $this->last_name = $workshop->last_name;
        $this->document_type = $workshop->document_type;
        $this->document = $workshop->document;
        $this->email = $workshop->email;
        $this->phone = $workshop->phone;
        $this->program_id = $workshop->program_id;
    }

    public function render()
    {
        return view('livewire.workshops-show');
    }
}
