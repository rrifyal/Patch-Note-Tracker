@extends('layouts.app')

@section('title', $patchNote->judul)

@section('content')
    @php
        $game = $patchNote->game;
    @endphp

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('games.index') }}">Daftar Game</a></li>
            <li class="breadcrumb-item"><a href="{{ route('games.show', $game) }}">{{ $game->nama }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">v{{ $patchNote->versi }}</li>
        </ol>
    </nav>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
                <div>
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                        <span class="badge text-bg-dark">v{{ $patchNote->versi }}</span>
                        <span class="text-muted small">{{ $patchNote->tanggal_rilis->translatedFormat('d F Y') }}</span>
                    </div>

                    <h1 class="h3 mb-1">{{ $patchNote->judul }}</h1>
                    <p class="small text-muted mb-2">
                        Game: <a href="{{ route('games.show', $game) }}">{{ $game->nama }}</a>
                    </p>

                    @if ($patchNote->ringkasan)
                        <p class="mb-0">{{ $patchNote->ringkasan }}</p>
                    @endif
                </div>

                @auth
                    <div class="d-flex gap-2">
                        <a href="{{ route('games.patch-notes.edit', [$game, $patchNote]) }}"
                           class="btn btn-sm btn-outline-secondary">Edit</a>

                        <form method="POST" action="{{ route('games.patch-notes.destroy', [$game, $patchNote]) }}"
                              onsubmit="return confirm('Hapus patch note v{{ $patchNote->versi }} beserta semua perubahannya?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </div>
                @endauth
            </div>
        </div>
    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h2 class="h4 mb-0">Daftar Perubahan</h2>

        @auth
            <a href="{{ route('patch-notes.changes.create', $patchNote) }}" class="btn btn-primary">
                + Tambah Perubahan
            </a>
        @endauth
    </div>

    @if ($patchNote->changes->isEmpty())
        <div class="alert alert-info">
            Belum ada perubahan yang dicatat untuk patch note ini.
            @auth
                <a href="{{ route('patch-notes.changes.create', $patchNote) }}" class="alert-link">
                    Tambahkan perubahan pertama
                </a>.
            @endauth
        </div>
    @else
        @foreach (\App\Models\GameChange::TIPE_LIST as $tipe)
            @php
                $changes = $groupedChanges->get($tipe, collect());
            @endphp

            @if ($changes->isNotEmpty())
                <div class="card shadow-sm mb-3">
                    <div class="card-header bg-white d-flex align-items-center gap-2">
                        <span class="badge text-bg-{{ \App\Models\GameChange::badgeColor($tipe) }}">
                            {{ \App\Models\GameChange::label($tipe) }}
                        </span>
                        <span class="text-muted small">{{ $changes->count() }} perubahan</span>
                    </div>

                    <div class="list-group list-group-flush">
                        @foreach ($changes as $change)
                            <div class="list-group-item">
                                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
                                    <div>
                                        <strong>{{ $change->target ?: 'Umum' }}</strong>
                                        <p class="mb-0 small">{{ $change->deskripsi }}</p>
                                    </div>

                                    @auth
                                        <div class="d-flex gap-1">
                                            <a href="{{ route('patch-notes.changes.edit', [$patchNote, $change]) }}"
                                               class="btn btn-sm btn-outline-secondary">Edit</a>

                                            <form method="POST"
                                                  action="{{ route('patch-notes.changes.destroy', [$patchNote, $change]) }}"
                                                  onsubmit="return confirm('Hapus perubahan ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                            </form>
                                        </div>
                                    @endauth
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        @endforeach
    @endif

    <a href="{{ route('games.show', $game) }}" class="btn btn-outline-secondary mt-2">
        &larr; Kembali ke {{ $game->nama }}
    </a>
@endsection
