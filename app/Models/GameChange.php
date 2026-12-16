<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GameChange extends Model
{
    public const TIPE_LIST = ['buff', 'nerf', 'fix', 'fitur_baru'];

    protected $fillable = ['patch_note_id', 'tipe', 'target', 'deskripsi'];

    /**
     * Warna badge Bootstrap untuk tiap tipe perubahan.
     */
    public static function badgeColor(string $tipe): string
    {
        return [
            'buff' => 'success',
            'nerf' => 'danger',
            'fix' => 'warning',
            'fitur_baru' => 'primary',
        ][$tipe] ?? 'secondary';
    }

    /**
     * Label tampilan untuk tiap tipe perubahan.
     */
    public static function label(string $tipe): string
    {
        return [
            'buff' => 'Buff',
            'nerf' => 'Nerf',
            'fix' => 'Fix',
            'fitur_baru' => 'Fitur Baru',
        ][$tipe] ?? ucfirst($tipe);
    }

    public function patchNote(): BelongsTo
    {
        return $this->belongsTo(PatchNote::class);
    }
}
