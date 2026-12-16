@extends('layouts.app')

@section('title', 'Edit Perubahan')

@section('content')
    @php($game = $patchNote->game)

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('games.index') }}">Daftar Game</a></li>
            <li class="breadcrumb-item"><a href="{{ route('games.show', $game) }}">{{ $game->nama }}</a></li>
            <li class="breadcrumb-item"><a href="{{ route('patch-notes.show', $patchNote) }}">v{{ $patchNote->versi }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">Edit Perubahan</li>
        </ol>
    </nav>

    <div class="card shadow-sm">
        <div class="card-body">
            <h1 class="h4 mb-1">Edit Perubahan</h1>
            <p class="text-muted small mb-3">
                Patch note <strong>v{{ $patchNote->versi }} — {{ $patchNote->judul }}</strong>
            </p>

            <form method="POST" action="{{ route('patch-notes.changes.update', [$patchNote, $change]) }}">
                @csrf
                @method('PUT')
                @include('changes.partials.form', ['change' => $change])

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="{{ route('patch-notes.show', $patchNote) }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
