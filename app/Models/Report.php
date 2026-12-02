<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Report extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'game_id', 'user_id', 'jenis', 'email',
        'alasan', 'is_anonymous', 'status',
    ];

    protected function casts(): array
    {
        return [
            'is_anonymous' => 'boolean',
            'tanggal_lapor' => 'datetime',
        ];
    }

    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}