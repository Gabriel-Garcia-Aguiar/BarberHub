@extends('layouts.app')

@section('title', 'Horários - BarberHub')

@section('content')
<div class="stack">
    <div class="page-title">
        <h1>Horários de funcionamento</h1>
        <p>Configure o expediente e o intervalo do almoço.</p>
    </div>

    <div class="card">
        <form method="POST" action="{{ route('business-hours.update') }}">
            @csrf
            @method('PUT')
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Dia</th>
                            <th>Abertura</th>
                            <th>Fechamento</th>
                            <th>Almoço início</th>
                            <th>Almoço fim</th>
                            <th>Fechado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($hours as $hour)
                            <tr>
                                <td>{{ ['Domingo','Segunda-feira','Terça-feira','Quarta-feira','Quinta-feira','Sexta-feira','Sábado'][$hour->day_of_week] }}</td>
                                <td><input type="time" name="hours[{{ $loop->index }}][start_time]" value="{{ old('hours.'.$loop->index.'.start_time', $hour->start_time) }}"></td>
                                <td><input type="time" name="hours[{{ $loop->index }}][end_time]" value="{{ old('hours.'.$loop->index.'.end_time', $hour->end_time) }}"></td>
                                <td><input type="time" name="hours[{{ $loop->index }}][lunch_start]" value="{{ old('hours.'.$loop->index.'.lunch_start', $hour->lunch_start ?? '') }}"></td>
                                <td><input type="time" name="hours[{{ $loop->index }}][lunch_end]" value="{{ old('hours.'.$loop->index.'.lunch_end', $hour->lunch_end ?? '') }}"></td>
                                <td><input type="checkbox" name="hours[{{ $loop->index }}][is_closed]" value="1" {{ old('hours.'.$loop->index.'.is_closed', $hour->is_closed) ? 'checked' : '' }}></td>
                                <input type="hidden" name="hours[{{ $loop->index }}][day_of_week]" value="{{ $hour->day_of_week }}">
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div style="margin-top: 1rem;">
                <button class="btn btn-primary" type="submit">Salvar horários</button>
            </div>
        </form>
    </div>
</div>
@endsection
