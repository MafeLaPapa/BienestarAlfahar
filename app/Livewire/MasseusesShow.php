<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Masseuse;

class MasseusesShow extends Component
{
    public $masseuse_id;
    public $name;
    public $last_name;
    public $email;
    public $phone;

    public function mount(Masseuse $masseuse)
    {
        $this->masseuse_id = $masseuse;
        $this->name = $masseuse->name;
        $this->last_name = $masseuse->last_name;
        $this->email = $masseuse->email;
        $this->phone = $masseuse->phone;
    }

    public function render()
    {
        return view('livewire.masseuses-show');
    }
}
