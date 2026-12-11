<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Playlist extends Model
{
    protected $fillable = [
        'uuid',
        'user_id',
        'title',
    ];

    // Dans l'URL, on utilise l'uuid au lieu de l'id
    public function getRouteKeyName()
    {
        return 'uuid';
    }

    // Une playlist appartient à un user
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Une playlist contient plusieurs musiques
    public function tracks(): BelongsToMany
    {
        return $this->belongsToMany(Track::class)->withPivot('plays_count')->withTimestamps();
    }
}