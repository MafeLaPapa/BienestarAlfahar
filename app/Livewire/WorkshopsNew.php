<?php

namespace App\Livewire;

use App\Models\Program;
use App\Models\Workshop;
use Livewire\Component;
use App\Mail\WorkshopCreated;
use Illuminate\Support\Facades\Mail;


class WorkshopsNew extends Component
{
    public $name;
    public $last_name;
    public $document_type = '';
    public $document;
    public $email;
    public $phone;
    public $program_id  = '';

    protected $rules = [
        'name' => 'required|min:3|max:50',
        'last_name' => 'required|min:3|max:50',
        'document_type' => 'required',
        'document' => 'required|numeric',
        'email' => 'required|email',
        'phone' => 'required|min:10',
        'program_id' => 'required',
    ];

    public function create()
{
    $data = $this->validate();

    // Crear el workshop
    $workshop = Workshop::create([
        'name' => $data['name'],
        'last_name' => $data['last_name'],
        'document_type' => $data['document_type'],
        'document' => $data['document'],
        'email' => $data['email'],
        'phone' => $data['phone'],
        'program_id' => $data['program_id'],
    ]);

    // Obtener el programa relacionado
    $program = Program::find($data['program_id']);

    // Enviar el correo con el workshop y el programa
    Mail::to($workshop->email)->send(new \App\Mail\WorkshopCreated($workshop, $program));

    session()->flash('message', 'Creado con éxito');

    return redirect()->route('workshops.create');
}

    public function render()
    {
        $programs = Program::all();
        return view('livewire.workshops-new', compact('programs'));
    }
}
