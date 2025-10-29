<?php

namespace App\Livewire;

use App\Models\Date;
use App\Models\Massage;
use App\Models\Masseuse;
use Livewire\Component;

class DatesEdit extends Component
{
    public $date_id;
    public $name;
    public $last_name;
    public $document_type;
    public $document;
    public $email;
    public $phone;
    public $day;
    public $hour;
    public $cost;
    public $duration;
    public $massagesSelected = [];
    public $masseusesSelected = [];

    protected $rules = [
        'name' => 'required|min:3|max:50',
        'last_name' => 'required|min:3|max:50',
        'document_type' => 'required',
        'document' => 'required|numeric',
        'email' => 'required|email',
        'phone' => 'required|min:10',
        'day' => 'required|date|after_or_equal:today',
        'hour' => 'required',
        'massagesSelected' => 'required|array',
        'masseusesSelected' => 'required|array',
    ];

    public function mount(Date $date)
    {
        $this->date_id = $date->id;
        $this->name = $date->name;
        $this->last_name = $date->last_name;
        $this->document_type = $date->document_type;
        $this->document = $date->document;
        $this->email = $date->email;
        $this->phone = $date->phone;
        $this->day = $date->day;
        $this->hour = $date->hour;
        $this->massagesSelected = $date->massages->pluck('id')->toArray();
        $this->masseusesSelected = $date->masseuses->pluck('id')->toArray();
    }

    public function edit()
    {
        $data = $this->validate();

        $totalCost = collect($this->massagesSelected)->map(function ($massageId) {
            return Massage::find($massageId)->cost;
        })->sum();
        
        $totalDurationInSeconds = collect($this->massagesSelected)->map(function ($massageId) {
            return $this->convertDurationToSeconds(Massage::find($massageId)->duration);
        })->sum();
        
        $totalDuration = $this->convertSecondsToDuration($totalDurationInSeconds);

        $date = Date::find($this->date_id);

        $date->name = $data['name'];
        $date->last_name = $data['last_name'];
        $date->document_type = $data['document_type'];
        $date->document = $data['document'];
        $date->email = $data['email'];
        $date->phone = $data['phone'];
        $date->day = $data['day'];
        $date->hour = $data['hour'];
        $date->cost = $totalCost;
        $date->duration = $totalDuration;

        $date->save();

        $date->massages()->sync($this->massagesSelected);
        $date->masseuses()->sync($this->masseusesSelected);

        session()->flash('message', 'Editado con éxito');

        return redirect()->route('dates.edit', $date);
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
        $massages = Massage::all();
        $masseuses = Masseuse::all();

        return view('livewire.dates-edit', compact('massages', 'masseuses'));
    }
}
