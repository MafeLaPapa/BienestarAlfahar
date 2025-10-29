<?php

namespace App\Livewire;

use App\Models\Masseuse;
use Livewire\Component;

class MasseusesAll extends Component
{
    public $term;

    protected $listeners = ['termSearch' => 'search'];

    public function search($term)
    {
        $this->term = $term;
    }

    public function delete(Masseuse $masseuse)
    {
        $masseuse->delete();

        return redirect()->route('masseuses.index');
    }

    public function render()
    {
        $masseuses = Masseuse::when($this->term, function($query){
            $query->where('name', 'LIKE', "%" . $this->term . "%")
            ->orWhere('last_name', 'LIKE', "%" . $this->term . "%");
        })->paginate(10);

        return view('livewire.masseuses-all', compact('masseuses'));
    }
}
