<?php

namespace App\Livewire;

use App\Models\Info;
use Livewire\Component;
use App\Models\Workshop;
use App\Models\Program;
use App\Models\Date;

class InfoAll extends Component
{
    public $term;

    protected $listeners = ['termSearch' => 'search'];

    public function search($term)
    {
        $this->term = $term;
    }

    public function render()
    {
        // Balance de Workshops por mes
        $workshopBalances = Workshop::selectRaw('YEAR(date) as year, MONTH(date) as month, COUNT(*) as total_workshops, SUM(programs.cost) as total_workshop_cost')
        ->join('programs', 'workshops.program_id', '=', 'programs.id')
        ->groupBy('year', 'month')
        ->get();

        // Balance de Dates (citas) por mes
        $dateBalances = Date::selectRaw('YEAR(day) as year, MONTH(day) as month, COUNT(*) as total_dates, SUM(cost) as total_date_cost')
            ->groupBy('year', 'month')
            ->get();

        // Combinar ambos balances por mes
        $balances = collect($workshopBalances)->merge($dateBalances)->groupBy(function($item) {
            return $item->year . '-' . $item->month;
        })->map(function ($group) {
            return [
                'year' => $group->first()->year,
                'month' => $group->first()->month,
                'total_workshops' => $group->sum('total_workshops'),
                'total_dates' => $group->sum('total_dates'),
                'total_cost' => $group->sum('total_workshop_cost') + $group->sum('total_date_cost'),
            ];
        });

        return view('livewire.info-all', compact('balances'));
    }
}
