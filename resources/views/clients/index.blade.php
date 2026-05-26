@extends('layouts.app')

@section('title', 'Clientes - BarberHub')

@section('content')
<div class="stack">
    <div class="topline">
        <div class="page-title">
            <h1>Clientes</h1>
            <p>Cadastre e acompanhe a base de clientes.</p>
        </div>
        <a href="{{ route('clients.create') }}" class="btn btn-primary">+ Novo cliente</a>
    </div>

    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Telefone</th>
                        <th>E-mail</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($clients as $client)
                        <tr>
                            <td>{{ $client->name }}</td>
                            <td>{{ $client->phone }}</td>
                            <td>{{ $client->email ?? '—' }}</td>
                            <td class="inline-actions">
                                <a href="{{ route('clients.show', $client) }}" class="btn btn-secondary">Histórico</a>
                                <a href="{{ route('clients.edit', $client) }}" class="btn btn-secondary">Editar</a>
                                <form action="{{ route('clients.destroy', $client) }}" method="POST" onsubmit="return confirm('Excluir cliente?')">@csrf @method('DELETE')<button class="btn btn-secondary">Excluir</button></form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="muted">Nenhum cliente cadastrado.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
