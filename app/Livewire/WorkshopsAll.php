<?php

namespace App\Livewire;

use App\Models\Workshop;
use Livewire\Component;

class WorkshopsAll extends Component
{
    public $term;

    protected $listeners = ['termSearch' => 'search'];

    public function search($term)
    {
        $this->term = $term;
    }

    public function delete(Workshop $workshop)
    {
        $workshop->delete();

        return redirect()->route('workshops.index');
    }

    public function render()
    {
        $workshops = Workshop::when($this->term, function($query){
            $query->where('name', 'LIKE', "%" . $this->term . "%")
            ->orWhere('last_name', 'LIKE', "%" . $this->term . "%")
            ->orWhere('document', 'LIKE', "%" . $this->term . "%");
        })->paginate(10);

        return view('livewire.workshops-all', compact('workshops'));
    }
}
