@extends('layouts.app')

@section('title', 'Daftar Game')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">Daftar Game</h1>
            <p class="text-muted mb-0">Kumpulan game beserta riwayat patch note-nya.</p>
        </div>

        @auth
            <a href="{{ route('games.create') }}" class="btn btn-primary">+ Tambah Game</a>
        @endauth
    </div>

    @if ($games->isEmpty())
        <div class="alert alert-info">
            Belum ada game yang terdaftar.
            @auth
                <a href="{{ route('games.create') }}" class="alert-link">Tambahkan game pertama</a>.
            @endauth
        </div>
    @else
        <div class="row g-4">
            @foreach ($games as $game)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm">
                        @if ($game->gambar)
                            <img src="{{ $game->gambar }}" class="card-img-top cover-img" alt="Cover {{ $game->nama }}"
                                 onerror="this.outerHTML='<div class=&quot;cover-placeholder bg-secondary-subtle d-flex align-items-center justify-content-center&quot;><span class=&quot;display-4&quot;>🎮</span></div>'">
                        @else
                            <div class="cover-placeholder bg-secondary-subtle d-flex align-items-center justify-content-center">
                                <span class="display-4">🎮</span>
                            </div>
                        @endif

                        <div class="card-body d-flex flex-column">
                            <h2 class="h5 card-title mb-1">
                                <a href="{{ route('games.show', $game) }}" class="text-decoration-none">{{ $game->nama }}</a>
                            </h2>

                            <p class="small text-muted mb-2">
                                {{ $game->genre ?: 'Genre belum diisi' }}
                                @if ($game->developer)
                                    &middot; {{ $game->developer }}
                                @endif
                            </p>

                            <div class="mb-3">
                                <span class="badge text-bg-light border">{{ $game->patch_notes_count }} patch note</span>
                            </div>

                            <div class="mt-auto d-flex gap-2">
                                <a href="{{ route('games.show', $game) }}" class="btn btn-sm btn-outline-primary">Lihat Detail</a>

                                @auth
                                    <a href="{{ route('games.edit', $game) }}" class="btn btn-sm btn-outline-secondary">Edit</a>

                                    <form method="POST" action="{{ route('games.destroy', $game) }}"
                                          onsubmit="return confirm('Hapus game {{ $game->nama }} beserta semua patch note-nya?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
