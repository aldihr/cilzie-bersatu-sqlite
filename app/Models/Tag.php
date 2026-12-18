<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Tag extends Model
{
    protected $fillable = [
        'name',
        'slug',
    ];

    public function berita(): BelongsToMany
    {
        return $this->belongsToMany(Berita::class, 'berita_tag', 'tag_id', 'berita_id')
            ->withTimestamps();
    }
}
