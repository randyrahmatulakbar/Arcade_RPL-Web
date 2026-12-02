<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Member extends Model
{
    protected $fillable = ['game_id', 'nama', 'peran'];

    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }
}