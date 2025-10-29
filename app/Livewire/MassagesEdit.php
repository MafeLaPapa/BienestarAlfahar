<?php

namespace App\Livewire;

use App\Models\Massage;
use Livewire\Component;

class MassagesEdit extends Component
{
    public $massage_id;
    public $name;
    public $description;
    public $duration;
    public $cost;

    protected $rules = [
        'name' => 'required|min:3|max:30',
        'description' => 'required|min:3|max:255',
        'duration' => 'required',
        'cost' => 'required',
    ];

    public function mount(Massage $massage)
    {
        $this->massage_id = $massage->id;
        $this->name = $massage->name;
        $this->description = $massage->description;
        $this->duration = $massage->duration;
        $this->cost = $massage->cost;
    }

    public function edit()
    {
        $data = $this->validate();

        $massage = Massage::find($this->massage_id);

        $massage->name = $data['name'];
        $massage->description = $data['description'];
        $massage->duration = $data['duration'];
        $massage->cost = $data['cost'];

        $massage->save();

        session()->flash('message', 'Editado con éxito');

        return redirect()->route('massages.edit', $massage);
    }

    public function render()
    {
        return view('livewire.massages-edit');
    }
}
