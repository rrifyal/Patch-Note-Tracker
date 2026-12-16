@extends('layouts.app')

@section('title', 'Tambah Patch Note')

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('games.index') }}">Daftar Game</a></li>
            <li class="breadcrumb-item"><a href="{{ route('games.show', $game) }}">{{ $game->nama }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">Tambah Patch Note</li>
        </ol>
    </nav>

    <div class="card shadow-sm">
        <div class="card-body">
            <h1 class="h4 mb-1">Tambah Patch Note</h1>
            <p class="text-muted small mb-3">Untuk game <strong>{{ $game->nama }}</strong>.</p>

            <form method="POST" action="{{ route('games.patch-notes.store', $game) }}">
                @csrf
                @include('patch-notes.partials.form', ['patchNote' => null])

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('games.show', $game) }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
