@extends('layouts.app')

@section('title', 'Edit Game')

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('games.index') }}">Daftar Game</a></li>
            <li class="breadcrumb-item"><a href="{{ route('games.show', $game) }}">{{ $game->nama }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">Edit</li>
        </ol>
    </nav>

    <div class="card shadow-sm">
        <div class="card-body">
            <h1 class="h4 mb-3">Edit Game: {{ $game->nama }}</h1>

            <form method="POST" action="{{ route('games.update', $game) }}">
                @csrf
                @method('PUT')
                @include('games.partials.form', ['game' => $game])

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="{{ route('games.show', $game) }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
