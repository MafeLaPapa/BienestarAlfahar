<?php

namespace App\Livewire;

use App\Models\Date;
use App\Models\Masseuse;
use Livewire\Component;

class TimetablesIndex extends Component
{
    public $term;
    public $masseuse;

    protected $listeners = ['termSearch' => 'search'];

    public function search_bar()
    {
        $this->validate([
            'term' => 'required|date',
        ]);
    }

    public function mount(Masseuse $masseuse)
    {
        $this->masseuse = $masseuse;
    }

    public function render()
    {
        $dates = Date::whereHas('masseuses', function($query) {
            $query->where('masseuse_id', $this->masseuse->id);
        })
        ->when($this->term, function($query) {
            $query->where('day', 'LIKE', "%" . $this->term . "%");
        })
        ->paginate(5);

        return view('livewire.timetables-index', compact('dates'));
    }
}
