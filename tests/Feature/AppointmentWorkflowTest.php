<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Client;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class AppointmentWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_blocks_conflicting_bookings_and_dashboard_reports_today_metrics(): void
    {
        $service = Service::create([
            'name' => 'Corte',
            'duration' => 40,
            'price' => 5000,
        ]);

        $clientA = Client::create([
            'name' => 'João da Silva',
            'phone' => '11999990000',
            'notes' => 'Chega 10 minutos antes.',
        ]);

        $clientB = Client::create([
            'name' => 'Maria Souza',
            'phone' => '11888880000',
        ]);

        $slot = Carbon::today()->setHour(10)->setMinute(0);

        $this->post(route('appointments.store'), [
            'client_id' => $clientA->id,
            'service_id' => $service->id,
            'appointment_at' => $slot->toDateTimeString(),
            'notes' => 'Primeiro agendamento',
        ])->assertRedirect(route('appointments.index'));

        $response = $this->from(route('appointments.create'))->post(route('appointments.store'), [
            'client_id' => $clientB->id,
            'service_id' => $service->id,
            'appointment_at' => $slot->toDateTimeString(),
            'notes' => 'Segundo agendamento',
        ]);

        $response->assertRedirect(route('appointments.create'));
        $response->assertSessionHasErrors('appointment_at');
        $this->assertSame(1, Appointment::count());

        Appointment::create([
            'client_id' => $clientA->id,
            'service_id' => $service->id,
            'appointment_at' => $slot->copy()->addMinutes(40),
            'duration_minutes' => 40,
            'price_cents' => 5000,
            'status' => 'completed',
            'notes' => 'Serviço concluído',
        ]);

        $dashboard = $this->get(route('dashboard'));

        $dashboard->assertStatus(200);
        $dashboard->assertViewHas('todayAppointments', 2);
        $dashboard->assertViewHas('dailyRevenue', 5000);
        $dashboard->assertViewHas('clientCount', 2);
    }
}
