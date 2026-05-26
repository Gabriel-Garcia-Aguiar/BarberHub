<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $start = Carbon::parse($request->input('start_date', now()->subMonth()->toDateString()));
        $end = Carbon::parse($request->input('end_date', now()->toDateString()));

        $appointments = Appointment::with(['client', 'service'])
            ->whereBetween('appointment_at', [$start->startOfDay(), $end->endOfDay()])
            ->orderByDesc('appointment_at')
            ->get();

        $revenue = Appointment::whereBetween('appointment_at', [$start->startOfDay(), $end->endOfDay()])
            ->where('status', 'completed')
            ->sum('price_cents');

        $noShows = Appointment::whereBetween('appointment_at', [$start->startOfDay(), $end->endOfDay()])
            ->where('status', 'no_show')
            ->count();

        $cancellations = Appointment::whereBetween('appointment_at', [$start->startOfDay(), $end->endOfDay()])
            ->where('status', 'cancelled')
            ->count();

        return view('reports.index', compact('appointments', 'revenue', 'noShows', 'cancellations', 'start', 'end'));
    }
}
