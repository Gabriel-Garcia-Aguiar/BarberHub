<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\BusinessHour;
use App\Models\Client;
use App\Models\Service;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AppointmentController extends Controller
{
    public function index()
    {
        BusinessHour::ensureDefaults();

        $appointments = Appointment::with(['client', 'service'])
            ->orderBy('appointment_at')
            ->get();

        return view('appointments.index', compact('appointments'));
    }

    public function create(Request $request)
    {
        BusinessHour::ensureDefaults();

        $clients = Client::orderBy('name')->get();
        $services = Service::orderBy('name')->get();
        $selectedDate = $request->input('date', Carbon::today()->toDateString());
        $serviceId = (int) $request->input('service_id', $services->first()?->id ?? 0);
        $selectedService = $serviceId ? Service::find($serviceId) : null;

        $availableSlots = [];
        if ($selectedService) {
            $availableSlots = $this->availableSlots($selectedDate, $selectedService);
        }

        return view('appointments.create', compact('clients', 'services', 'selectedDate', 'serviceId', 'selectedService', 'availableSlots'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id' => ['required', 'exists:clients,id'],
            'service_id' => ['required', 'exists:services,id'],
            'appointment_at' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        $service = Service::findOrFail($validated['service_id']);
        $appointmentAt = Carbon::parse($validated['appointment_at']);

        if (! $this->isWithinBusinessHours($appointmentAt, $service)) {
            return back()->withErrors(['appointment_at' => 'O horário escolhido está fora do expediente configurado.'])->withInput();
        }

        $endAt = $appointmentAt->copy()->addMinutes($service->duration);

        if ($this->hasConflict($appointmentAt, $endAt)) {
            return back()->withErrors(['appointment_at' => 'Já existe um agendamento para esse horário.'])->withInput();
        }

        Appointment::create([
            'client_id' => $validated['client_id'],
            'service_id' => $validated['service_id'],
            'appointment_at' => $appointmentAt,
            'duration_minutes' => $service->duration,
            'price_cents' => $service->price_cents,
            'status' => 'scheduled',
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->route('appointments.index')->with('success', 'Agendamento criado com sucesso.');
    }

    public function edit(Appointment $appointment)
    {
        BusinessHour::ensureDefaults();

        $clients = Client::orderBy('name')->get();
        $services = Service::orderBy('name')->get();
        $selectedDate = $appointment->appointment_at->toDateString();
        $serviceId = $appointment->service_id;
        $selectedService = $appointment->service;
        $availableSlots = $this->availableSlots($selectedDate, $selectedService);

        return view('appointments.edit', compact('appointment', 'clients', 'services', 'selectedDate', 'serviceId', 'selectedService', 'availableSlots'));
    }

    public function update(Request $request, Appointment $appointment)
    {
        $validated = $request->validate([
            'client_id' => ['required', 'exists:clients,id'],
            'service_id' => ['required', 'exists:services,id'],
            'appointment_at' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        $service = Service::findOrFail($validated['service_id']);
        $appointmentAt = Carbon::parse($validated['appointment_at']);

        if (! $this->isWithinBusinessHours($appointmentAt, $service)) {
            return back()->withErrors(['appointment_at' => 'O horário escolhido está fora do expediente configurado.'])->withInput();
        }

        $endAt = $appointmentAt->copy()->addMinutes($service->duration);

        if ($this->hasConflict($appointmentAt, $endAt, $appointment->id)) {
            return back()->withErrors(['appointment_at' => 'Já existe um agendamento para esse horário.'])->withInput();
        }

        $appointment->update([
            'client_id' => $validated['client_id'],
            'service_id' => $validated['service_id'],
            'appointment_at' => $appointmentAt,
            'duration_minutes' => $service->duration,
            'price_cents' => $service->price_cents,
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->route('appointments.index')->with('success', 'Agendamento atualizado com sucesso.');
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();

        return redirect()->route('appointments.index')->with('success', 'Agendamento removido com sucesso.');
    }

    public function confirm(Appointment $appointment)
    {
        $appointment->update(['status' => 'confirmed']);

        return back()->with('success', 'Agendamento confirmado.');
    }

    public function complete(Appointment $appointment)
    {
        $appointment->update(['status' => 'completed']);

        return back()->with('success', 'Atendimento concluído.');
    }

    public function cancel(Appointment $appointment)
    {
        $appointment->update(['status' => 'cancelled']);

        return back()->with('success', 'Agendamento cancelado.');
    }

    public function markNoShow(Appointment $appointment)
    {
        $appointment->update(['status' => 'no_show']);

        return back()->with('success', 'Cliente marcado como não compareceu.');
    }

    protected function hasConflict(Carbon $start, Carbon $end, ?int $ignoreAppointmentId = null): bool
    {
        $query = Appointment::where('appointment_at', '<', $end)
            ->whereRaw('datetime(appointment_at, \'+\' || duration_minutes || \' minutes\') > ?', [$start]);

        if ($ignoreAppointmentId) {
            $query->where('id', '!=', $ignoreAppointmentId);
        }

        return $query->exists();
    }

    protected function isWithinBusinessHours(Carbon $appointmentAt, Service $service): bool
    {
        BusinessHour::ensureDefaults();

        $hours = BusinessHour::where('day_of_week', $appointmentAt->dayOfWeek)->first();

        if (! $hours || $hours->is_closed) {
            return false;
        }

        $start = $appointmentAt->copy()->setTimeFromTimeString($hours->start_time);
        $end = $appointmentAt->copy()->setTimeFromTimeString($hours->end_time);
        $lunchStart = $hours->lunch_start ? $appointmentAt->copy()->setTimeFromTimeString($hours->lunch_start) : null;
        $lunchEnd = $hours->lunch_end ? $appointmentAt->copy()->setTimeFromTimeString($hours->lunch_end) : null;
        $appointmentEnd = $appointmentAt->copy()->addMinutes($service->duration);

        if ($appointmentAt->lt($start) || $appointmentEnd->gt($end)) {
            return false;
        }

        if ($lunchStart && $lunchEnd) {
            return ! ($appointmentAt->lt($lunchEnd) && $appointmentEnd->gt($lunchStart));
        }

        return true;
    }

    protected function availableSlots(string $date, Service $service): array
    {
        BusinessHour::ensureDefaults();

        $day = Carbon::parse($date);
        $hours = BusinessHour::where('day_of_week', $day->dayOfWeek)->first();

        if (! $hours || $hours->is_closed) {
            return [];
        }

        $slots = [];
        $current = $day->copy()->setTimeFromTimeString($hours->start_time);
        $end = $day->copy()->setTimeFromTimeString($hours->end_time);
        $lunchStart = $hours->lunch_start ? $day->copy()->setTimeFromTimeString($hours->lunch_start) : null;
        $lunchEnd = $hours->lunch_end ? $day->copy()->setTimeFromTimeString($hours->lunch_end) : null;

        while ($current->copy()->addMinutes($service->duration)->lte($end)) {
            $slotEnd = $current->copy()->addMinutes($service->duration);
            $overlapsLunch = $lunchStart && $lunchEnd && $current->lt($lunchEnd) && $slotEnd->gt($lunchStart);

            if (! $overlapsLunch && ! $this->hasConflict($current, $slotEnd)) {
                $slots[] = $current->format('Y-m-d H:i:s');
            }

            $current->addMinutes(15);
        }

        return $slots;
    }
}
