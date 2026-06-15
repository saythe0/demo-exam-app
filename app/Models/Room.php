<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    protected $fillable = [
        'title',
        'price',
    ];

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }
}
