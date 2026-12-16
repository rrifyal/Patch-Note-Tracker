@extends('layouts.app')

@section('title', 'Edit Patch Note')

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('games.index') }}">Daftar Game</a></li>
            <li class="breadcrumb-item"><a href="{{ route('games.show', $game) }}">{{ $game->nama }}</a></li>
            <li class="breadcrumb-item"><a href="{{ route('patch-notes.show', $patchNote) }}">v{{ $patchNote->versi }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">Edit</li>
        </ol>
    </nav>

    <div class="card shadow-sm">
        <div class="card-body">
            <h1 class="h4 mb-1">Edit Patch Note</h1>
            <p class="text-muted small mb-3">
                Game <strong>{{ $game->nama }}</strong> &middot; versi {{ $patchNote->versi }}
            </p>

            <form method="POST" action="{{ route('games.patch-notes.update', [$game, $patchNote]) }}">
                @csrf
                @method('PUT')
                @include('patch-notes.partials.form', ['patchNote' => $patchNote])

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="{{ route('patch-notes.show', $patchNote) }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
