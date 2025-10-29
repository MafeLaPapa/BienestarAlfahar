<?php

namespace App\Livewire;
use Livewire\WithPagination;

use App\Models\Massage;
use Livewire\Component;

class MassagesAll extends Component
{
    public $term;

    protected $listeners = ['termSearch' => 'search'];

    public function search($term)
    {
        $this->term = $term;
    }

    public function delete(Massage $massage)
    {
        $massage->delete();

        return redirect()->route('massages.index');
    }

    public function render()
    {
        $massages = Massage::when($this->term, function($query){
            $query->where('name', 'LIKE', "%" . $this->term . "%");
        })->paginate(10);

        return view('livewire.massages-all', compact('massages'));
    }
}
