@extends('layouts.app')

@section('title', $game->nama)

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('games.index') }}">Daftar Game</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $game->nama }}</li>
        </ol>
    </nav>

    <div class="card shadow-sm mb-4">
        <div class="row g-0">
            <div class="col-md-4">
                @if ($game->gambar)
                    <img src="{{ $game->gambar }}" class="img-fluid rounded-start w-100 h-100"
                         style="object-fit: contain; background: #f8f9fa; padding: .75rem; min-height: 220px;" alt="Cover {{ $game->nama }}"
                         onerror="this.style.display='none'">
                @else
                    <div class="bg-secondary-subtle d-flex align-items-center justify-content-center rounded-start h-100"
                         style="min-height: 220px;">
                        <span class="display-1">🎮</span>
                    </div>
                @endif
            </div>

            <div class="col-md-8">
                <div class="card-body">
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
                        <div>
                            <h1 class="h3 mb-1">{{ $game->nama }}</h1>
                            <p class="text-muted mb-2">
                                {{ $game->genre ?: 'Genre belum diisi' }}
                                @if ($game->developer)
                                    &middot; {{ $game->developer }}
                                @endif
                            </p>
                            <span class="badge text-bg-dark">{{ $game->patchNotes->count() }} patch note</span>
                        </div>

                        @auth
                            <div class="d-flex gap-2">
                                <a href="{{ route('games.edit', $game) }}" class="btn btn-sm btn-outline-secondary">Edit Game</a>

                                <form method="POST" action="{{ route('games.destroy', $game) }}"
                                      onsubmit="return confirm('Hapus game {{ $game->nama }} beserta semua patch note-nya?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus Game</button>
                                </form>
                            </div>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
        <div>
            <h2 class="h4 mb-1">Timeline Patch Note</h2>
            <p class="text-muted small mb-0">
                @if ($tipe)
                    Menampilkan patch note yang memiliki perubahan tipe <strong>{{ \App\Models\GameChange::label($tipe) }}</strong>.
                @else
                    Diurutkan dari tanggal rilis terbaru.
                @endif
            </p>
        </div>

        @auth
            <a href="{{ route('games.patch-notes.create', $game) }}" class="btn btn-primary">+ Tambah Patch Note</a>
        @endauth
    </div>

    <form method="GET" action="{{ route('games.show', $game) }}" class="row g-2 align-items-end mb-4">
        <div class="col-sm-6 col-md-4">
            <label for="tipe" class="form-label small text-muted mb-1">Filter tipe perubahan</label>
            <select name="tipe" id="tipe" class="form-select" onchange="this.form.submit()">
                <option value="">Semua tipe</option>
                @foreach ($tipeList as $tipeItem)
                    <option value="{{ $tipeItem }}" @selected($tipe === $tipeItem)>
                        {{ \App\Models\GameChange::label($tipeItem) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-auto">
            <button type="submit" class="btn btn-outline-secondary">Terapkan</button>
        </div>

        @if ($tipe)
            <div class="col-auto">
                <a href="{{ route('games.show', $game) }}" class="btn btn-link">Reset filter</a>
            </div>
        @endif
    </form>

    @if ($patchNotes->isEmpty())
        <div class="alert alert-info">
            @if ($tipe)
                Tidak ada patch note dengan perubahan tipe {{ \App\Models\GameChange::label($tipe) }}.
            @else
                Belum ada patch note untuk game ini.
            @endif
        </div>
    @else
        <div class="patch-timeline">
            <div class="vstack gap-3">
                @foreach ($patchNotes as $patchNote)
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
                                <div>
                                    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                        <span class="badge text-bg-dark">v{{ $patchNote->versi }}</span>
                                        <span class="text-muted small">
                                            {{ $patchNote->tanggal_rilis->translatedFormat('d F Y') }}
                                        </span>
                                    </div>

                                    <h3 class="h5 mb-1">
                                        <a href="{{ route('patch-notes.show', $patchNote) }}" class="text-decoration-none">
                                            {{ $patchNote->judul }}
                                        </a>
                                    </h3>

                                    @if ($patchNote->ringkasan)
                                        <p class="text-muted small mb-2">{{ $patchNote->ringkasan }}</p>
                                    @endif
                                </div>

                                @auth
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('games.patch-notes.edit', [$game, $patchNote]) }}"
                                           class="btn btn-sm btn-outline-secondary">Edit</a>

                                        <form method="POST"
                                              action="{{ route('games.patch-notes.destroy', [$game, $patchNote]) }}"
                                              onsubmit="return confirm('Hapus patch note v{{ $patchNote->versi }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                        </form>
                                    </div>
                                @endauth
                            </div>

                            @if ($patchNote->changes->isEmpty())
                                <p class="text-muted small mb-0">Tidak ada perubahan pada filter ini.</p>
                            @else
                                <div class="list-group list-group-flush mt-2">
                                    @foreach ($patchNote->changes as $change)
                                        <div class="list-group-item px-0 py-2 d-flex gap-2">
                                            <span class="badge text-bg-{{ \App\Models\GameChange::badgeColor($change->tipe) }} align-self-start">
                                                {{ \App\Models\GameChange::label($change->tipe) }}
                                            </span>
                                            <div class="small">
                                                <strong>{{ $change->target ?: 'Umum' }}</strong> &mdash; {{ $change->deskripsi }}
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            <a href="{{ route('patch-notes.show', $patchNote) }}" class="btn btn-sm btn-outline-primary mt-3">
                                Lihat Detail Patch Note
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
@endsection
