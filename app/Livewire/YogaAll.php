<?php

namespace App\Livewire;

use App\Models\Program;
use Livewire\Component;

class YogaAll extends Component
{
    public $term;

    protected $listeners = ['termSearch' => 'search'];

    public function search($term)
    {
        $this->term = $term;
    }

    public function delete(Program $program)
    {
        $program->delete();
    
        return redirect()->route('programs.index');
    }

    public function render()
    {
        $programs = Program::when($this->term, function($query){
            $query->where('package', 'LIKE', "%" . $this->term . "%")
            ->orWhere('sessions', 'LIKE', "%" . $this->term . "%");
        })->paginate(10);

        return view('livewire.yoga-all', compact('programs'));
    }

}
