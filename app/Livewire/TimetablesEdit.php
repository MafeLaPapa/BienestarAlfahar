<?php

namespace App\Livewire;

use App\Models\Masseuse;
use App\Models\Timetable;
use Livewire\Component;

class TimetablesEdit extends Component
{
    public $days = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo'];
    public $start_times = [];
    public $end_times = [];
    public $masseuse_id;

    protected $rules = [
        'days.*' => 'required|string|in:Lunes,Martes,Miércoles,Jueves,Viernes,Sábado,Domingo',
        'start_times.*' => 'nullable',
        'end_times.*' => 'nullable',
        'masseuse_id' => 'exists:masseuses,id',
    ];

    public function mount(Masseuse $masseuse)
    {
        $this->masseuse_id = $masseuse->id;
    
        $timetables = Timetable::where('masseuse_id', $this->masseuse_id)->get();
        
        foreach ($timetables as $timetable) {
            $index = array_search($timetable->day, $this->days);
            if ($index !== false) {
                $this->start_times[$index] = $timetable->start_time;
                $this->end_times[$index] = $timetable->end_time;
            }
        }
    }

    public function edit()
    {
        $this->validate();

        Timetable::where('masseuse_id', $this->masseuse_id)->delete();

        foreach ($this->days as $index => $day) {
            if (!empty($this->start_times[$index]) || !empty($this->end_times[$index])) {
                Timetable::create([
                    'masseuse_id' => $this->masseuse_id,
                    'day' => $day,
                    'start_time' => $this->start_times[$index] ?: null,
                    'end_time' => $this->end_times[$index] ?: null,
                ]);
            }
        }

        session()->flash('message', 'Editado con éxito');

        return redirect()->route('home');
    }

    public function render()
    {
        return view('livewire.timetables-edit');
    }
}
