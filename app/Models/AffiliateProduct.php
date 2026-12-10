<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Affiliate products (Amazon, later noon) managed by the main app's admin panel.
 * The table is shared with the main app: read-only from the landing page.
 */
class AffiliateProduct extends Model
{
    protected $table = 'affiliate_products';

    protected $guarded = ['*'];

    /** API prices are only shown while refreshed within this window (Amazon's rules). */
    public const PRICE_MAX_AGE_MINUTES = 60;

    protected $casts = [
        'images' => 'array',
        'api_images' => 'array',
        'features' => 'array',
        'price' => 'float',
        'list_price' => 'float',
        'price_updated_at' => 'datetime',
        'synced_at' => 'datetime',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderByDesc('id');
    }

    public function localizedTitle(bool $english): string
    {
        return $english && $this->title_en ? $this->title_en : $this->title;
    }

    public function localizedDescription(bool $english): ?string
    {
        return $english && $this->description_en ? $this->description_en : $this->description;
    }

    /** Full URLs are kept; relative paths live on the main app's public disk. */
    public static function imageUrl(?string $image): ?string
    {
        if (!$image) {
            return null;
        }

        return preg_match('#^https?://#i', $image)
            ? $image
            : rtrim(config('app.main_app_url'), '/') . '/public/storage/' . ltrim($image, '/');
    }

    /** Admin images first, then API images, without empties or duplicates. */
    public function imageUrls(): array
    {
        return collect($this->images ?? [])
            ->map(fn ($image) => self::imageUrl($image))
            ->merge($this->api_images ?? [])
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    public function mainImage(): ?string
    {
        return $this->imageUrls()[0] ?? null;
    }

    /** Manual prices always show; API prices only within PRICE_MAX_AGE_MINUTES. */
    public function hasFreshPrice(): bool
    {
        if ($this->price === null) {
            return false;
        }
        if ($this->price_source === 'manual') {
            return true;
        }

        return $this->price_updated_at !== null
            && $this->price_updated_at->gt(now()->subMinutes(self::PRICE_MAX_AGE_MINUTES));
    }

    public function discountPercentage(): ?float
    {
        if ($this->price === null || !$this->list_price || $this->list_price <= $this->price) {
            return null;
        }

        return round(($this->list_price - $this->price) / $this->list_price * 100, 1);
    }
}
