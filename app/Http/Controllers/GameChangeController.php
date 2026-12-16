<?php

namespace App\Http\Controllers;

use App\Models\GameChange;
use App\Models\PatchNote;
use Illuminate\Http\Request;

class GameChangeController extends Controller
{
    /**
     * Form tambah perubahan untuk patch note tertentu (admin).
     */
    public function create(PatchNote $patchNote)
    {
        return view('changes.create', compact('patchNote'));
    }

    /**
     * Simpan perubahan baru di bawah patch note tertentu (admin).
     */
    public function store(Request $request, PatchNote $patchNote)
    {
        $data = $request->validate([
            'tipe' => ['required', 'in:'.implode(',', GameChange::TIPE_LIST)],
            'target' => ['nullable', 'string', 'max:255'],
            'deskripsi' => ['required', 'string'],
        ]);

        $patchNote->changes()->create($data);

        return redirect()
            ->route('patch-notes.show', $patchNote)
            ->with('success', 'Perubahan berhasil ditambahkan.');
    }

    /**
     * Form edit perubahan (admin).
     */
    public function edit(PatchNote $patchNote, GameChange $change)
    {
        $this->ensureBelongsToPatchNote($patchNote, $change);

        return view('changes.edit', compact('patchNote', 'change'));
    }

    /**
     * Update perubahan (admin).
     */
    public function update(Request $request, PatchNote $patchNote, GameChange $change)
    {
        $this->ensureBelongsToPatchNote($patchNote, $change);

        $data = $request->validate([
            'tipe' => ['required', 'in:'.implode(',', GameChange::TIPE_LIST)],
            'target' => ['nullable', 'string', 'max:255'],
            'deskripsi' => ['required', 'string'],
        ]);

        $change->update($data);

        return redirect()
            ->route('patch-notes.show', $patchNote)
            ->with('success', 'Perubahan berhasil diperbarui.');
    }

    /**
     * Hapus perubahan (admin).
     */
    public function destroy(PatchNote $patchNote, GameChange $change)
    {
        $this->ensureBelongsToPatchNote($patchNote, $change);

        $change->delete();

        return redirect()
            ->route('patch-notes.show', $patchNote)
            ->with('success', 'Perubahan berhasil dihapus.');
    }

    private function ensureBelongsToPatchNote(PatchNote $patchNote, GameChange $change): void
    {
        abort_unless($change->patch_note_id === $patchNote->id, 404);
    }
}
