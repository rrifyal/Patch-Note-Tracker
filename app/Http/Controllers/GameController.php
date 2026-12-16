<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\GameChange;
use Illuminate\Http\Request;

class GameController extends Controller
{
    /**
     * Tampilkan daftar semua game (publik).
     */
    public function index()
    {
        $games = Game::withCount('patchNotes')->latest()->get();

        return view('games.index', compact('games'));
    }

    /**
     * Form tambah game (admin).
     */
    public function create()
    {
        return view('games.create');
    }

    /**
     * Simpan game baru (admin).
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'genre' => ['nullable', 'string', 'max:255'],
            'developer' => ['nullable', 'string', 'max:255'],
            'gambar' => ['nullable', 'string', 'max:50000'],
        ]);

        $game = Game::create($data);

        return redirect()
            ->route('games.show', $game)
            ->with('success', 'Game berhasil ditambahkan.');
    }

    /**
     * Detail game + timeline patch note (publik).
     */
    public function show(Game $game)
    {
        $tipeList = GameChange::TIPE_LIST;
        $tipe = request()->query('tipe');

        if (! in_array($tipe, $tipeList, true)) {
            $tipe = null;
        }

        $patchNotes = $game->patchNotes()
            ->with(['changes' => function ($query) use ($tipe) {
                if ($tipe) {
                    $query->where('tipe', $tipe);
                }
            }])
            ->when($tipe, function ($query) use ($tipe) {
                $query->whereHas('changes', fn ($q) => $q->where('tipe', $tipe));
            })
            ->orderByDesc('tanggal_rilis')
            ->get();

        return view('games.show', compact('game', 'patchNotes', 'tipe', 'tipeList'));
    }

    /**
     * Form edit game (admin).
     */
    public function edit(Game $game)
    {
        return view('games.edit', compact('game'));
    }

    /**
     * Update game (admin).
     */
    public function update(Request $request, Game $game)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'genre' => ['nullable', 'string', 'max:255'],
            'developer' => ['nullable', 'string', 'max:255'],
            'gambar' => ['nullable', 'string', 'max:50000'],
        ]);

        $game->update($data);

        return redirect()
            ->route('games.show', $game)
            ->with('success', 'Game berhasil diperbarui.');
    }

    /**
     * Hapus game beserta patch note & perubahan di dalamnya (admin).
     */
    public function destroy(Game $game)
    {
        $game->delete();

        return redirect()
            ->route('games.index')
            ->with('success', 'Game berhasil dihapus.');
    }
}
