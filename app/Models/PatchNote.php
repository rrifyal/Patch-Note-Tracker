<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PatchNote extends Model
{
    protected $fillable = ['game_id', 'versi', 'tanggal_rilis', 'judul', 'ringkasan'];

    protected function casts(): array
    {
        return [
            'tanggal_rilis' => 'date',
        ];
    }

    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }

    public function changes(): HasMany
    {
        return $this->hasMany(GameChange::class);
    }
}
