<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\PatchNote;
use Illuminate\Http\Request;

class PatchNoteController extends Controller
{
    /**
     * Form tambah patch note untuk game tertentu (admin).
     */
    public function create(Game $game)
    {
        return view('patch-notes.create', compact('game'));
    }

    /**
     * Simpan patch note baru di bawah game tertentu (admin).
     */
    public function store(Request $request, Game $game)
    {
        $data = $request->validate([
            'versi' => ['required', 'string', 'max:255'],
            'tanggal_rilis' => ['required', 'date'],
            'judul' => ['required', 'string', 'max:255'],
            'ringkasan' => ['nullable', 'string'],
        ]);

        $patchNote = $game->patchNotes()->create($data);

        return redirect()
            ->route('patch-notes.show', $patchNote)
            ->with('success', 'Patch note berhasil ditambahkan.');
    }

    /**
     * Detail patch note + semua perubahan di dalamnya (publik).
     */
    public function show(PatchNote $patchNote)
    {
        $patchNote->load(['game', 'changes']);

        $groupedChanges = $patchNote->changes->groupBy('tipe');

        return view('patch-notes.show', compact('patchNote', 'groupedChanges'));
    }

    /**
     * Form edit patch note (admin).
     */
    public function edit(Game $game, PatchNote $patchNote)
    {
        $this->ensureBelongsToGame($game, $patchNote);

        return view('patch-notes.edit', compact('game', 'patchNote'));
    }

    /**
     * Update patch note (admin).
     */
    public function update(Request $request, Game $game, PatchNote $patchNote)
    {
        $this->ensureBelongsToGame($game, $patchNote);

        $data = $request->validate([
            'versi' => ['required', 'string', 'max:255'],
            'tanggal_rilis' => ['required', 'date'],
            'judul' => ['required', 'string', 'max:255'],
            'ringkasan' => ['nullable', 'string'],
        ]);

        $patchNote->update($data);

        return redirect()
            ->route('patch-notes.show', $patchNote)
            ->with('success', 'Patch note berhasil diperbarui.');
    }

    /**
     * Hapus patch note beserta perubahannya (admin).
     */
    public function destroy(Game $game, PatchNote $patchNote)
    {
        $this->ensureBelongsToGame($game, $patchNote);

        $patchNote->delete();

        return redirect()
            ->route('games.show', $game)
            ->with('success', 'Patch note berhasil dihapus.');
    }

    private function ensureBelongsToGame(Game $game, PatchNote $patchNote): void
    {
        abort_unless($patchNote->game_id === $game->id, 404);
    }
}
