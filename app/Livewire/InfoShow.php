<?php
namespace App\Livewire;

use App\Models\Date;
use App\Models\Workshop;
use Livewire\Component;

class InfoShow extends Component
{
    public $month;
    public $year;

    public function mount($month, $year)
    {
        $this->month = $month;
        $this->year = $year;
    }

    public function render()
    {
        // Obtener total de workshops y su costo
        $workshopDetails = Workshop::selectRaw('COUNT(*) as total_workshops, SUM(programs.cost) as total_workshop_cost')
            ->join('programs', 'workshops.program_id', '=', 'programs.id')
            ->whereYear('date', $this->year)  // Usa $this->year
            ->whereMonth('date', $this->month) // Usa $this->month
            ->first();

        // Obtener total de citas (dates) y su costo
        $dateDetails = Date::selectRaw('COUNT(*) as total_dates, SUM(cost) as total_date_cost')
            ->whereYear('day', $this->year) // Usa $this->year
            ->whereMonth('day', $this->month) // Usa $this->month
            ->first();

        // Combinar resultados
        $totalWorkshops = $workshopDetails->total_workshops ?? 0;
        $totalWorkshopCost = $workshopDetails->total_workshop_cost ?? 0;
        $totalDates = $dateDetails->total_dates ?? 0;
        $totalDateCost = $dateDetails->total_date_cost ?? 0;

        $totalCost = $totalWorkshopCost + $totalDateCost;

        // Obtener balance mensual de workshops para otros usos (si necesario)
        $workshopBalances = Workshop::selectRaw('YEAR(date) as year, MONTH(date) as month, SUM(programs.cost) as total_cost')
            ->join('programs', 'workshops.program_id', '=', 'programs.id')
            ->groupBy('year', 'month')
            ->get();

        // Pasar datos a la vista
        return view('livewire.info-show', [
            'year' => $this->year,
            'month' => $this->month,
            'totalWorkshops' => $totalWorkshops,
            'totalWorkshopCost' => $totalWorkshopCost,
            'totalDates' => $totalDates,
            'totalDateCost' => $totalDateCost,
            'totalCost' => $totalCost,
            'workshopBalances' => $workshopBalances,
        ]);
    }
}
