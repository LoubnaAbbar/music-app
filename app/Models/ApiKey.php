<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApiKey extends Model
{
    protected $fillable = [
        'uuid',
        'user_id',
        'name',
        'key',
    ];

    // On ne renvoie jamais la clé (même hashée) au front
    protected $hidden = [
        'key',
    ];

    public function getRouteKeyName()
    {
        return 'uuid';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}