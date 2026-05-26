@extends('layouts.app')

@section('title', 'Relatórios - BarberHub')

@section('content')
<div class="stack">
    <div class="page-title">
        <h1>Relatórios</h1>
        <p>Analise receita, cancelamentos e no-shows no período.</p>
    </div>

    <div class="card">
        <form method="GET" action="{{ route('reports.index') }}" class="form-grid">
            <div class="field">
                <label for="start_date">Início</label>
                <input type="date" id="start_date" name="start_date" value="{{ $start->toDateString() }}">
            </div>
            <div class="field">
                <label for="end_date">Fim</label>
                <input type="date" id="end_date" name="end_date" value="{{ $end->toDateString() }}">
            </div>
            <div style="align-self:end;">
                <button class="btn btn-primary" type="submit">Filtrar</button>
            </div>
        </form>
    </div>

    <div class="summary-row">
        <div class="card">
            <div class="muted">Receita do período</div>
            <div class="summary-number">R$ {{ number_format($revenue / 100, 2, ',', '.') }}</div>
        </div>
        <div class="card">
            <div class="muted">No-shows</div>
            <div class="summary-number">{{ $noShows }}</div>
        </div>
        <div class="card">
            <div class="muted">Cancelamentos</div>
            <div class="summary-number">{{ $cancellations }}</div>
        </div>
    </div>

    <div class="card">
        <h3>Atendimentos do período</h3>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Cliente</th>
                        <th>Serviço</th>
                        <th>Data</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($appointments as $appointment)
                        <tr>
                            <td>{{ $appointment->client?->name ?? 'Cliente' }}</td>
                            <td>{{ $appointment->service?->name ?? 'Serviço' }}</td>
                            <td>{{ $appointment->appointment_at->format('d/m/Y H:i') }}</td>
                            <td><span class="badge badge-{{ str_replace('_', '-', $appointment->status) }}">{{ $appointment->status }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="muted">Nenhum atendimento encontrado.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
