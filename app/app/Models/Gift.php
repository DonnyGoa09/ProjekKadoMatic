<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Gift extends Model
{
    protected $fillable = [
        'partner_id', 'name', 'slug', 'description', 'price', 'image_path', 'stock_status', 'is_active',
    ];

    protected function casts(): array
    {
        return ['price' => 'integer', 'is_active' => 'boolean'];
    }

    public function partner(): BelongsTo
    {
        return $this->belongsTo(Partner::class);
    }

    public function eventCategories(): BelongsToMany
    {
        return $this->belongsToMany(EventCategory::class);
    }

    public function ageGroups(): BelongsToMany
    {
        return $this->belongsToMany(AgeGroup::class);
    }

    public function getPhotoUrlAttribute(): string
    {
        if ($this->image_path) {
            if (str_starts_with($this->image_path, 'images/')) {
                return asset($this->image_path);
            }

            return rtrim((string) config('services.supabase.url'), '/').'/storage/v1/object/public/'
                .rawurlencode((string) config('services.supabase.storage_bucket')).'/'.implode('/', array_map('rawurlencode', explode('/', $this->image_path)));
        }

        return asset(file_exists(public_path('images/'.$this->slug.'.webp'))
            ? 'images/'.$this->slug.'.webp'
            : 'images/gift-guide.webp');
    }
}
