<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class AgeGroup extends Model
{
    protected $fillable = ['name', 'slug', 'min_age', 'max_age', 'is_active'];

    protected function casts(): array
    {
        return ['min_age' => 'integer', 'max_age' => 'integer', 'is_active' => 'boolean'];
    }

    public function gifts(): BelongsToMany
    {
        return $this->belongsToMany(Gift::class);
    }
}
