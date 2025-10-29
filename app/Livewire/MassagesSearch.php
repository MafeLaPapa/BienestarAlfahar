<?php

namespace App\Livewire;

use Livewire\Component;

class MassagesSearch extends Component
{
    public $term = '';

    public function search_bar()
    {
        $this->dispatch('termSearch', $this->term);
    }

    public function render()
    {
        return view('livewire.massages-search');
    }
}
