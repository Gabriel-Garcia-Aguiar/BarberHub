@extends('layouts.app')

@section('title', 'Novo cliente - BarberHub')

@section('content')
<div class="stack">
    <div class="page-title">
        <h1>Novo cliente</h1>
        <p>Cadastre a pessoa e os detalhes de contato.</p>
    </div>

    <div class="card">
        <form method="POST" action="{{ route('clients.store') }}">
            @csrf
            <div class="form-grid">
                <div class="field">
                    <label for="name">Nome</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required>
                </div>
                <div class="field">
                    <label for="phone">Telefone</label>
                    <input id="phone" name="phone" type="text" value="{{ old('phone') }}">
                </div>
                <div class="field">
                    <label for="email">E-mail</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}">
                </div>
                <div class="field" style="grid-column: 1 / -1;">
                    <label for="notes">Observações</label>
                    <textarea id="notes" name="notes">{{ old('notes') }}</textarea>
                </div>
            </div>
            <div style="margin-top: 1rem;">
                <button class="btn btn-primary" type="submit">Salvar cliente</button>
                <a href="{{ route('clients.index') }}" class="btn btn-secondary">Voltar</a>
            </div>
        </form>
    </div>
</div>
@endsection
