<?php

namespace App\Livewire;

use Livewire\Component;

class Search extends Component
{
    public $term = '';

    public function search_bar()
    {
        $this->dispatch('termSearch', $this->term);
    }
}
