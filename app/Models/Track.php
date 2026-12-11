<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Track extends Model
{
    /** @use HasFactory<\Database\Factories\TrackFactory> */
    use HasFactory;

    protected $fillable = [
        'uuid',
        'title',
        'artist',
        'image',
        'music',
        'display',
        'play_count',
    ];

    // Une musique peut être dans plusieurs playlists
    public function playlists(): BelongsToMany
    {
        return $this->belongsToMany(Playlist::class)->withPivot('plays_count')->withTimestamps();
    }
}