@extends('layouts.app')

@section('title', 'Perfil do barbeiro - BarberHub')

@section('content')
<div class="stack">
    <div class="page-title">
        <h1>Perfil do barbeiro</h1>
        <p>Atualize a identidade visual e a descrição do seu negócio.</p>
    </div>

    <div class="card">
        <form method="POST" action="{{ route('barber.update') }}">
            @csrf
            @method('PUT')
            <div class="form-grid">
                <div class="field">
                    <label for="name">Nome</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $profile->name) }}" required>
                </div>
                <div class="field">
                    <label for="instagram">Instagram</label>
                    <input id="instagram" name="instagram" type="text" value="{{ old('instagram', $profile->instagram) }}">
                </div>
                <div class="field">
                    <label for="photo_url">URL da foto</label>
                    <input id="photo_url" name="photo_url" type="url" value="{{ old('photo_url', $profile->photo_url) }}">
                </div>
                <div class="field">
                    <label for="address">Endereço</label>
                    <input id="address" name="address" type="text" value="{{ old('address', $profile->address) }}">
                </div>
                <div class="field" style="grid-column: 1 / -1;">
                    <label for="bio">Biografia</label>
                    <textarea id="bio" name="bio">{{ old('bio', $profile->bio) }}</textarea>
                </div>
            </div>
            <div style="margin-top: 1rem;">
                <button class="btn btn-primary" type="submit">Salvar perfil</button>
            </div>
        </form>
    </div>
</div>
@endsection
