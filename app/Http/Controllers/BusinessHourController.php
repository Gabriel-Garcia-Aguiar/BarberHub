<?php

namespace App\Http\Controllers;

use App\Models\BusinessHour;
use Illuminate\Http\Request;

class BusinessHourController extends Controller
{
    public function index()
    {
        BusinessHour::ensureDefaults();
        $hours = BusinessHour::orderBy('day_of_week')->get();

        return view('business-hours.index', compact('hours'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'hours' => ['required', 'array'],
            'hours.*.day_of_week' => ['required', 'integer', 'between:0,6'],
            'hours.*.start_time' => ['nullable', 'date_format:H:i'],
            'hours.*.end_time' => ['nullable', 'date_format:H:i'],
            'hours.*.lunch_start' => ['nullable', 'date_format:H:i'],
            'hours.*.lunch_end' => ['nullable', 'date_format:H:i'],
            'hours.*.is_closed' => ['boolean'],
        ]);

        foreach ($validated['hours'] as $payload) {
            BusinessHour::updateOrCreate(
                ['day_of_week' => $payload['day_of_week']],
                [
                    'start_time' => $payload['start_time'] ?? null,
                    'end_time' => $payload['end_time'] ?? null,
                    'lunch_start' => $payload['lunch_start'] ?? null,
                    'lunch_end' => $payload['lunch_end'] ?? null,
                    'is_closed' => (bool) ($payload['is_closed'] ?? false),
                ]
            );
        }

        return redirect()->route('business-hours.index')->with('success', 'Horário de funcionamento atualizado.');
    }
}
