<?php

namespace App\Livewire;

use App\Models\Program;
use App\Models\Workshop;
use Livewire\Component;

class WorkshopsEdit extends Component
{
    public $workshop_id;
    public $name;
    public $last_name;
    public $document_type;
    public $document;
    public $email;
    public $phone;
    public $program_id;

    protected $rules = [
        'name' => 'required|min:3|max:50',
        'last_name' => 'required|min:3|max:50',
        'document_type' => 'required',
        'document' => 'required|numeric',
        'email' => 'required|email',
        'phone' => 'required|min:10',
        'program_id' => 'required',
    ];

    public function mount(Workshop $workshop)
    {
        $this->workshop_id = $workshop->id;
        $this->name = $workshop->name;
        $this->last_name = $workshop->last_name;
        $this->document_type = $workshop->document_type;
        $this->document = $workshop->document;
        $this->email = $workshop->email;
        $this->phone = $workshop->phone;
        $this->program_id = $workshop->program_id;
    }

    public function edit()
    {
        $data = $this->validate();

        $workshop = Workshop::find($this->workshop_id);

        $workshop->name = $data['name'];
        $workshop->last_name = $data['last_name'];
        $workshop->document_type = $data['document_type'];
        $workshop->document = $data['document'];
        $workshop->email = $data['email'];
        $workshop->phone = $data['phone'];
        $workshop->program_id = $data['program_id'];

        session()->flash('message', 'Editado con éxito');

        return redirect()->route('workshops.edit', $workshop);
    }

    public function render()
    {
        $programs = Program::all();

        return view('livewire.workshops-edit', compact('programs'));
    }
}
