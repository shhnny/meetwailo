<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    public $timestamps = false;

    protected $fillable = ['name', 'color'];

    public function waitingItems(): HasMany
    {
        return $this->hasMany(WaitingItem::class);
    }
}
