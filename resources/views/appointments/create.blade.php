@extends('layouts.app')

@section('title', 'Novo agendamento - BarberHub')

@section('content')
<div class="stack">
    <div class="topline">
        <div class="page-title">
            <h1>Novo agendamento</h1>
            <p>Selecione cliente, serviço e o horário disponível.</p>
        </div>
    </div>

    <div class="card">
        <form method="POST" action="{{ route('appointments.store') }}">
            @csrf
            <div class="form-grid">
                <div class="field">
                    <label for="client_id">Cliente</label>
                    <select id="client_id" name="client_id" required>
                        <option value="">Selecione</option>
                        @foreach ($clients as $client)
                            <option value="{{ $client->id }}" {{ old('client_id') == $client->id ? 'selected' : '' }}>{{ $client->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label for="service_id">Serviço</label>
                    <select id="service_id" name="service_id" required>
                        <option value="">Selecione</option>
                        @foreach ($services as $service)
                            <option value="{{ $service->id }}" {{ (old('service_id', $serviceId) == $service->id) ? 'selected' : '' }}>{{ $service->name }} · {{ $service->duration }} min</option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label for="date">Data</label>
                    <input type="date" id="date" name="date" value="{{ old('date', $selectedDate) }}">
                </div>

                <div class="field">
                    <label for="appointment_at">Horário</label>
                    <input type="datetime-local" id="appointment_at" name="appointment_at" value="{{ old('appointment_at') }}" required>
                </div>

                <div class="field" style="grid-column: 1 / -1;">
                    <label for="notes">Observações</label>
                    <textarea id="notes" name="notes">{{ old('notes') }}</textarea>
                </div>
            </div>

            @if ($availableSlots)
                <div class="card" style="margin-top: 1rem;">
                    <h3>Horários disponíveis</h3>
                    <div class="inline-actions">
                        @foreach ($availableSlots as $slot)
                            <button type="button" class="btn btn-secondary" onclick="document.getElementById('appointment_at').value = '{{ str_replace(' ', 'T', $slot) }}'">{{ \Illuminate\Support\Carbon::parse($slot)->format('H:i') }}</button>
                        @endforeach
                    </div>
                </div>
            @endif

            <div style="margin-top: 1rem;">
                <button class="btn btn-primary" type="submit">Salvar agendamento</button>
                <a href="{{ route('appointments.index') }}" class="btn btn-secondary">Voltar</a>
            </div>
        </form>
    </div>
</div>
@endsection
