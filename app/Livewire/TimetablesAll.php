<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Masseuse;

class TimetablesAll extends Component
{
    public $term;

    protected $listeners = ['termSearch' => 'search'];

    public function search($term)
    {
        $this->term = $term;
    }

    public function render()
    {
        $masseuses = Masseuse::when($this->term, function($query){
            $query->where('name', 'LIKE', "%" . $this->term . "%")
            ->orWhere('last_name', 'LIKE', "%" . $this->term . "%");
        })->paginate(10);

        return view('livewire.timetables-all', compact('masseuses'));
    }
}
