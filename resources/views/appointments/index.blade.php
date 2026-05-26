@extends('layouts.app')

@section('title', 'Agenda - BarberHub')

@section('content')
<div class="stack">
    <div class="topline">
        <div class="page-title">
            <h1>Agenda</h1>
            <p>Gerencie agendamentos, confirmações, concluídos e não comparecimentos.</p>
        </div>
        <div>
            <a href="{{ route('appointments.create') }}" class="btn btn-primary">+ Novo agendamento</a>
        </div>
    </div>

    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Cliente</th>
                        <th>Serviço</th>
                        <th>Data/Hora</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($appointments as $appointment)
                        <tr>
                            <td>{{ $appointment->client?->name ?? 'Cliente' }}</td>
                            <td>{{ $appointment->service?->name ?? 'Serviço' }}</td>
                            <td>{{ $appointment->appointment_at->format('d/m/Y H:i') }}</td>
                            <td><span class="badge badge-{{ str_replace('_', '-', $appointment->status) }}">{{ $appointment->status }}</span></td>
                            <td class="inline-actions">
                                <a class="btn btn-secondary" href="{{ route('appointments.edit', $appointment) }}">Editar</a>
                                <form action="{{ route('appointments.confirm', $appointment) }}" method="POST">@csrf<button class="btn btn-secondary">Confirmar</button></form>
                                <form action="{{ route('appointments.complete', $appointment) }}" method="POST">@csrf<button class="btn btn-secondary">Concluir</button></form>
                                <form action="{{ route('appointments.no-show', $appointment) }}" method="POST">@csrf<button class="btn btn-secondary">No-show</button></form>
                                <form action="{{ route('appointments.cancel', $appointment) }}" method="POST">@csrf<button class="btn btn-secondary">Cancelar</button></form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="muted">Nenhum agendamento cadastrado.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
