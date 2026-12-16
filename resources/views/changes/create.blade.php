@extends('layouts.app')

@section('title', 'Tambah Perubahan')

@section('content')
    @php($game = $patchNote->game)

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('games.index') }}">Daftar Game</a></li>
            <li class="breadcrumb-item"><a href="{{ route('games.show', $game) }}">{{ $game->nama }}</a></li>
            <li class="breadcrumb-item"><a href="{{ route('patch-notes.show', $patchNote) }}">v{{ $patchNote->versi }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">Tambah Perubahan</li>
        </ol>
    </nav>

    <div class="card shadow-sm">
        <div class="card-body">
            <h1 class="h4 mb-1">Tambah Perubahan</h1>
            <p class="text-muted small mb-3">
                Patch note <strong>v{{ $patchNote->versi }} — {{ $patchNote->judul }}</strong>
            </p>

            <form method="POST" action="{{ route('patch-notes.changes.store', $patchNote) }}">
                @csrf
                @include('changes.partials.form', ['change' => null])

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('patch-notes.show', $patchNote) }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
