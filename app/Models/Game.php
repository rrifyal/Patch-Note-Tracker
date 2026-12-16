<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Game extends Model
{
    protected $fillable = ['nama', 'genre', 'developer', 'gambar'];

    public function patchNotes(): HasMany
    {
        return $this->hasMany(PatchNote::class);
    }
}
