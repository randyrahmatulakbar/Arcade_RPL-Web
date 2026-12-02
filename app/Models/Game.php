<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Game extends Model
{
    protected $fillable = [
        'judul', 'tagline', 'nama_kelompok',
        'deskripsi', 'gambar_cover', 'link_itch', 'link_github',
        'status', 'is_unggulan',
    ];

    protected function casts(): array
    {
        return [
            'is_unggulan' => 'boolean',
        ];
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class);
    }

    public function members(): HasMany
    {
        return $this->hasMany(Member::class);
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }
}