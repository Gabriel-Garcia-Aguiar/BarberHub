@extends('layouts.app')

@section('title', 'Dashboard - BarberHub')

@section('content')
<div class="stack">
    <div class="topline">
        <div class="page-title">
            <h1>Dashboard</h1>
            <p>Visão geral da operação da sua barbearia.</p>
        </div>
        <a href="{{ route('appointments.create') }}" class="btn btn-primary">+ Novo agendamento</a>
    </div>

    <div class="status-grid">
        <div class="card">
            <div class="muted">Agendamentos hoje</div>
            <div class="summary-number">{{ $todayAppointments }}</div>
        </div>
        <div class="card">
            <div class="muted">Receita hoje</div>
            <div class="summary-number">R$ {{ number_format($dailyRevenue / 100, 2, ',', '.') }}</div>
        </div>
        <div class="card">
            <div class="muted">Clientes ativos</div>
            <div class="summary-number">{{ $clientCount }}</div>
        </div>
        <div class="card">
            <div class="muted">Próximos atendimentos</div>
            <div class="summary-number">{{ $upcoming }}</div>
        </div>
    </div>

    <div class="summary-row">
        <div class="card">
            <div class="muted">Receita semanal</div>
            <div class="summary-number">R$ {{ number_format($weeklyRevenue / 100, 2, ',', '.') }}</div>
        </div>
        <div class="card">
            <div class="muted">Receita mensal</div>
            <div class="summary-number">R$ {{ number_format($monthlyRevenue / 100, 2, ',', '.') }}</div>
        </div>
        <div class="card">
            <div class="muted">Serviços mais pedidos</div>
            <ul class="list-ul">
                @forelse ($topServices as $service)
                    <li>{{ $service->name }} ({{ $service->appointments_count }})</li>
                @empty
                    <li>Nenhum serviço cadastrado.</li>
                @endforelse
            </ul>
        </div>
    </div>

    <div class="summary-row">
        <div class="card">
            <h3>Agenda do dia</h3>
            @forelse ($recentAppointments as $appointment)
                <div style="padding: 0.75rem 0; border-bottom: 1px solid rgba(255,255,255,0.06);">
                    <strong>{{ $appointment->client?->name ?? 'Cliente' }}</strong><br>
                    <span class="muted">{{ $appointment->appointment_at->format('H:i') }} · {{ $appointment->service?->name ?? 'Serviço' }}</span>
                </div>
            @empty
                <p class="muted">Nenhum atendimento para hoje.</p>
            @endforelse
        </div>

        <div class="card">
            <h3>Próximos passos</h3>
            <ul class="list-ul">
                <li>Confirme agendamentos pendentes para reduzir faltas.</li>
                <li>Mantenha horários e intervalo do almoço atualizados.</li>
                <li>Atualize o perfil do barbeiro para reforçar a marca.</li>
            </ul>
        </div>
    </div>
</div>
@endsection
