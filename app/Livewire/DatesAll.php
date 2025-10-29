<?php

namespace App\Livewire;

use App\Models\Date;
use Livewire\Component;
use App\Mail\AppointmentCancelled;
use Illuminate\Support\Facades\Mail; 

class DatesAll extends Component
{
    public $term;

    protected $listeners = ['termSearch' => 'search'];

    public function search($term)
    {
        $this->term = $term;
    }

    public function delete(Date $date)
    {
        // Enviar el correo de cancelación antes de eliminar el registro
        Mail::to($date->email)->send(new AppointmentCancelled($date));
    
        // Eliminar el registro
        $date->delete();
    
        session()->flash('message', 'Cita eliminada con éxito y se ha notificado al usuario.');
    
        return redirect()->route('dates.index');
    }

    public function render()
    {
        $dates = Date::when($this->term, function($query){
            $query->where('name', 'LIKE', "%" . $this->term . "%")
            ->orWhere('last_name', 'LIKE', "%" . $this->term . "%")
            ->orWhere('document', 'LIKE', "%" . $this->term . "%");
        })->paginate(10);

        return view('livewire.dates-all', compact('dates'));
    }
}
