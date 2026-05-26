<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\BusinessHour;
use App\Models\Client;
use App\Models\Service;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        BusinessHour::ensureDefaults();

        $today = Carbon::today();
        $startOfWeek = Carbon::now()->startOfWeek();
        $startOfMonth = Carbon::now()->startOfMonth();

        $todayAppointments = Appointment::whereDate('appointment_at', $today)->count();
        $dailyRevenue = Appointment::whereDate('appointment_at', $today)->where('status', 'completed')->sum('price_cents');
        $clientCount = Client::count();
        $weeklyRevenue = Appointment::whereBetween('appointment_at', [$startOfWeek, $startOfWeek->copy()->endOfWeek()])->where('status', 'completed')->sum('price_cents');
        $monthlyRevenue = Appointment::whereBetween('appointment_at', [$startOfMonth, $startOfMonth->copy()->endOfMonth()])->where('status', 'completed')->sum('price_cents');
        $upcoming = Appointment::where('appointment_at', '>=', now())->whereIn('status', ['scheduled', 'confirmed'])->count();

        $recentAppointments = Appointment::with(['client', 'service'])
            ->whereDate('appointment_at', $today)
            ->orderBy('appointment_at')
            ->get();

        $topServices = Service::withCount(['appointments' => function ($query) use ($startOfMonth) {
            $query->whereBetween('appointment_at', [$startOfMonth, $startOfMonth->copy()->endOfMonth()]);
        }])
            ->orderByDesc('appointments_count')
            ->take(3)
            ->get();

        return view('dashboard', compact(
            'todayAppointments',
            'dailyRevenue',
            'clientCount',
            'weeklyRevenue',
            'monthlyRevenue',
            'upcoming',
            'recentAppointments',
            'topServices'
        ));
    }
}
