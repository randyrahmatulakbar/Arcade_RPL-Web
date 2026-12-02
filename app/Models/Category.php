<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Category extends Model
{
    protected $fillable = ['nama_kategori', 'deskripsi'];

    public function games(): BelongsToMany
    {
        return $this->belongsToMany(Game::class);
    }
}