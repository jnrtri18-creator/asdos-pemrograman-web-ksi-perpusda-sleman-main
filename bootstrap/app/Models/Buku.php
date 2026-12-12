<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['judul', 'harga', 'deskripsi', 'genre_id', 'gambar_cover'])]
class Buku extends Model
{
    public function genre(): BelongsTo
    {
        return $this->belongsTo(Genre::class);
    }

    public function coverUrl(): ?string
    {
        if (blank($this->gambar_cover)) {
            return null;
        }

        return asset('storage/'.ltrim($this->gambar_cover, '/'));
    }
}
