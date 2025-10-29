<?php

namespace App\Livewire;

use App\Models\Date;
use App\Models\Massage;
use App\Models\Masseuse;
use Livewire\Component;

class DatesShow extends Component
{
    public $date_id;
    public $name;
    public $last_name;
    public $document_type;
    public $document;
    public $email;
    public $phone;
    public $day;
    public $hour;
    public $cost;
    public $duration;
    public $massagesSelected = [];
    public $masseusesSelected = [];

    public function mount(Date $date)
    {
        $this->date_id = $date;
        $this->name = $date->name;
        $this->last_name = $date->last_name;
        $this->document_type = $date->document_type;
        $this->document = $date->document;
        $this->email = $date->email;
        $this->phone = $date->phone;
        $this->day = $date->day;
        $this->hour = $date->hour;
        $this->cost = $date->cost;
        $this->duration = $date->duration;
        $this->massagesSelected = $date->massages;
        $this->masseusesSelected = $date->masseuses;
    }

    public function render()
    {
        return view('livewire.dates-show');
    }
}
