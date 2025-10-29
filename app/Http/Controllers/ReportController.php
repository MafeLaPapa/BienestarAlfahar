<?php

namespace App\Http\Controllers;

use App\Models\Info;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function generateReport()
    {
        $currentMonth = now()->format('Y-m');
        $existingInfo = Info::where('month', $currentMonth)->first();

        if (!$existingInfo) {
            $totalMassagesCount = \App\Models\Date::whereMonth('created_at', now()->month)->count();
            $totalYogaCount = \App\Models\Workshop::whereMonth('created_at', now()->month)->count();

            $totalMassages = \App\Models\Date::whereMonth('created_at', now()->month)->sum('cost');
            $totalYoga = \App\Models\Workshop::whereMonth('created_at', now()->month)->sum('cost');

            Info::create([
                'month' => $currentMonth,
                'massages' => $totalMassagesCount,
                'yoga' => $totalYogaCount,
                'total_massages' => $totalMassages,
                'total_yoga' => $totalYoga,
                'total_month' => $totalMassages + $totalYoga,
            ]);
        }
    }
}
