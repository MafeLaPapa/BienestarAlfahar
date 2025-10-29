<?php

namespace App\Livewire;

use App\Models\Date;
use App\Models\Massage;
use Livewire\Component;
use App\Models\Masseuse;
use App\Mail\AppointmentCreated;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;

class DatesNew extends Component
{
    public $name;
    public $last_name;
    public $document_type = '';
    public $document;
    public $email;
    public $phone;
    public $day;
    public $hour;
    public $massagesSelected = [];
    public $masseusesSelected = [];

    // Define las reglas de validación en un método en lugar de una propiedad
    protected function rules()
    {
        return [
            'name' => 'required|min:3|max:50',
            'last_name' => 'required|min:3|max:50',
            'document_type' => 'required',
            'document' => 'required|numeric',
            'email' => 'required|email',
            'phone' => 'required|min:10',
            'day' => 'required|date',
            'hour' => 'required',
            'massagesSelected' => 'required|array',
            'masseusesSelected' => ['required', 'array', $this->masseusesAvailabilityRule()],
        ];
    }

    protected function masseusesAvailabilityRule()
    {
        $day = $this->day;
        $hour = $this->hour;
        $masseusesSelected = $this->masseusesSelected;
    
        $conflictingAppointments = Masseuse::whereIn('id', $masseusesSelected)
            ->whereHas('dates', function ($query) use ($day, $hour) {
                $query->whereDate('day', $day)
                      ->whereTime('hour', $hour);
            })
            ->exists();
    
        if ($conflictingAppointments) {
            $this->addError('masseusesSelected', 'Uno o más masajistas seleccionados no están disponibles en la fecha y hora indicadas.');
        }
    }
    
    public $hourOptions = [];

    public function mount()
    {
        $this->generateHourOptions();
    }

    public function generateHourOptions()
    {
        $startHour = 7; // Hora de inicio (7 AM)
        $endHour = 22;  // Hora de finalización (10 PM)
        $options = [];

        for ($hour = $startHour; $hour <= $endHour; $hour++) {
            $amPm = $hour >= 12 ? 'PM' : 'AM';
            $displayHour = $hour > 12 ? $hour - 12 : ($hour == 0 ? 12 : $hour);

            for ($minute = 0; $minute <= 59; $minute += 30) {
                $time = sprintf('%02d:%02d %s', $displayHour, $minute, $amPm);
                $value = sprintf('%02d:%02d', $hour, $minute);
                $options[] = ['value' => $value, 'label' => $time];
            }
        }

        $this->hourOptions = $options;
    }

    public function updatedDay()
    {
        $this->validateOnly('day');
        $this->validateOnly('hour');
    }

    public function updatedHour()
    {
        $this->validateOnly('hour');
        $this->validateOnly('masseusesSelected');
    }

    public function create()
    {
          // Llama a la regla de disponibilidad antes de la validación
        $this->masseusesAvailabilityRule();

        // Si hay errores, detiene la ejecución
        if ($this->getErrorBag()->has('masseusesSelected')) {
            return;
        }

        // Valida utilizando el método rules()
        $data = $this->validate();

        $totalCost = collect($this->massagesSelected)->map(function ($massageId) {
            return Massage::find($massageId)->cost;
        })->sum();

        $totalDurationInSeconds = collect($this->massagesSelected)->map(function ($massageId) {
            return $this->convertDurationToSeconds(Massage::find($massageId)->duration);
        })->sum();

        $totalDuration = $this->convertSecondsToDuration($totalDurationInSeconds);

        $date = Date::create([
            'name' => $data['name'],
            'last_name' => $data['last_name'],
            'document_type' => $data['document_type'],
            'document' => $data['document'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'day' => $data['day'],
            'hour' => $data['hour'],
            'cost' => $totalCost,
            'duration' => $totalDuration,
        ]);

        $date->massages()->sync($this->massagesSelected);
        $date->masseuses()->sync($this->masseusesSelected);

        $massages = Massage::whereIn('id', $this->massagesSelected)->get();

        Mail::to($data['email'])->send(new AppointmentCreated($date, $massages));

        session()->flash('message', 'Cita creada con éxito');

        return redirect()->route('dates.create');
    }

    protected function convertDurationToSeconds($duration)
    {
        list($hours, $minutes, $seconds) = explode(':', $duration);
        return ($hours * 3600) + ($minutes * 60) + $seconds;
    }

    protected function convertSecondsToDuration($seconds)
    {
        $hours = floor($seconds / 3600);
        $minutes = floor(($seconds % 3600) / 60);
        $seconds = $seconds % 60;

        return sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);
    }

    public function render()
    {
        $masseuses = Masseuse::all();
        $massages = Massage::all();

        return view('livewire.dates-new', compact('massages', 'masseuses'));
    }
}
