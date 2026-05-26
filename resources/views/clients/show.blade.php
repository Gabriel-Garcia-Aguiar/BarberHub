@extends('layouts.app')

@section('title', 'Histórico do cliente - BarberHub')

@section('content')
<div class="stack">
    <div class="page-title">
        <h1>{{ $client->name }}</h1>
        <p>{{ $client->phone ?? 'Sem telefone' }} · {{ $client->email ?? 'Sem e-mail' }}</p>
    </div>

    <div class="card">
        <h3>Observações</h3>
        <p class="muted">{{ $client->notes ?? 'Nenhuma observação cadastrada.' }}</p>
    </div>

    <div class="card">
        <h3>Histórico de atendimentos</h3>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Data</th>
                        <th>Serviço</th>
                        <th>Status</th>
                        <th>Valor</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($appointments as $appointment)
                        <tr>
                            <td>{{ $appointment->appointment_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $appointment->service?->name ?? 'Serviço' }}</td>
                            <td><span class="badge badge-{{ str_replace('_', '-', $appointment->status) }}">{{ $appointment->status }}</span></td>
                            <td>R$ {{ number_format($appointment->price_cents / 100, 2, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="muted">Nenhum atendimento registrado.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
