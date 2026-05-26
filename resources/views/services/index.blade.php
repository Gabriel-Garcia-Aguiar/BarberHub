@extends('layouts.app')

@section('title', 'Serviços - BarberHub')

@section('content')
<div class="stack">
    <div class="topline">
        <div class="page-title">
            <h1>Serviços</h1>
            <p>Cadastre e organize os serviços oferecidos.</p>
        </div>
    </div>

    @if (session('success'))
        <div class="flash">{{ session('success') }}</div>
    @endif

    <div class="card">
        <h3>Novo serviço</h3>
        <form method="POST" action="{{ route('services.store') }}">
            @csrf
            <div class="form-grid">
                <div class="field">
                    <label for="name">Nome</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required>
                </div>
                <div class="field">
                    <label for="duration">Duração (minutos)</label>
                    <input id="duration" name="duration" type="number" min="1" value="{{ old('duration') }}" required>
                </div>
                <div class="field">
                    <label for="price">Preço (cents)</label>
                    <input id="price" name="price" type="number" min="0" value="{{ old('price') }}" required>
                </div>
            </div>
            <div style="margin-top: 1rem;">
                <button class="btn btn-primary" type="submit">Criar serviço</button>
            </div>
        </form>
    </div>

    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Duração</th>
                        <th>Preço</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($services as $service)
                        <tr>
                            <td>{{ $service->name }}</td>
                            <td>{{ $service->duration }} min</td>
                            <td>{{ number_format($service->price) }}¢</td>
                            <td class="inline-actions">
                                <a href="{{ route('services.edit', $service) }}" class="btn btn-secondary">Editar</a>
                                <form action="{{ route('services.destroy', $service) }}" method="POST" onsubmit="return confirm('Excluir este serviço?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-secondary" type="submit">Excluir</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="muted">Nenhum serviço cadastrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
