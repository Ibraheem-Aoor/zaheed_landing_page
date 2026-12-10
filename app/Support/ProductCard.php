<?php

namespace App\Support;

use App\Models\AffiliateProduct;
use App\Models\DigitalProduct;
use Illuminate\Support\Carbon;

/**
 * A display-ready product card. Both product sources (our own digital products
 * and affiliate products sold on other stores) are mapped into this shape so
 * they render with the exact same card component.
 */
final class ProductCard
{
    public const TYPE_OWN = 'zaheed';
    public const TYPE_AFFILIATE = 'affiliate';

    public function __construct(
        public readonly string $type,
        public readonly string $name,
        public readonly ?string $description,
        public readonly ?string $image,
        /** The price the customer pays; null = no price is shown. */
        public readonly ?float $price,
        /** The price before the discount; only set when greater than $price. */
        public readonly ?float $listPrice,
        public readonly ?float $discountPercentage,
        public readonly string $currency,
        public readonly string $url,
        /** Affiliate only: the store key, e.g. "amazon". */
        public readonly ?string $source = null,
        /** Affiliate only: when the shown price was set (drives the price notice). */
        public readonly ?Carbon $priceUpdatedAt = null,
    ) {
    }

    /**
     * Our own products: clicking them sends the user to the app download page.
     */
    public static function fromDigitalProduct(DigitalProduct $product): self
    {
        $original = (float) $product->original_price;
        $discounted = $product->discounted_price !== null ? (float) $product->discounted_price : null;
        $hasDiscount = $discounted !== null && $discounted > 0 && $discounted < $original;

        return new self(
            type: self::TYPE_OWN,
            name: (string) $product->getTranslation('name'),
            description: $product->getTranslation('description'),
            image: $product->thumbnail_path ? digital_product_asset($product->thumbnail_path) : null,
            price: $hasDiscount ? $discounted : $original,
            listPrice: $hasDiscount ? $original : null,
            discountPercentage: (float) $product->discount_percentage > 0 ? (float) $product->discount_percentage : null,
            currency: (string) $product->currency,
            url: route('app.download'),
        );
    }

    /**
     * Affiliate products: read-only, bought on the partner store through affiliate_url.
     * A price is only shown while it is "fresh" (see AffiliateProduct::hasFreshPrice).
     */
    public static function fromAffiliate(AffiliateProduct $product): self
    {
        $english = app()->getLocale() === 'en';
        $fresh = $product->hasFreshPrice();
        $discount = $fresh ? $product->discountPercentage() : null;

        return new self(
            type: self::TYPE_AFFILIATE,
            name: $product->localizedTitle($english),
            description: $product->localizedDescription($english),
            image: $product->mainImage(),
            price: $fresh ? $product->price : null,
            listPrice: $discount ? $product->list_price : null,
            discountPercentage: $discount,
            currency: $product->currency ?: 'SAR',
            url: trim($product->affiliate_url),
            source: $product->source,
            priceUpdatedAt: $fresh ? $product->price_updated_at : null,
        );
    }

    public function isAffiliate(): bool
    {
        return $this->type === self::TYPE_AFFILIATE;
    }

    public function hasPrice(): bool
    {
        return $this->price !== null;
    }

    public function hasDiscount(): bool
    {
        return $this->hasPrice() && $this->listPrice !== null && $this->listPrice > $this->price;
    }

    public function savings(): float
    {
        return $this->hasDiscount() ? $this->listPrice - $this->price : 0.0;
    }

    /** The store's display name, e.g. "Amazon" / "أمازون". */
    public function platformName(): ?string
    {
        if ($this->source === null) {
            return null;
        }
        $key = 'general.products_page.platforms.' . $this->source;
        $name = __($key);

        return $name === $key ? ucfirst($this->source) : $name;
    }

    /** Boxicons class of the store's logo; a generic store icon when there's no logo. */
    public function platformIcon(): string
    {
        return match ($this->source) {
            'amazon' => 'bxl-amazon',
            default => 'bx-store',
        };
    }

    /** "Price as of" time, shown in the site's display timezone. */
    public function priceUpdatedAtLabel(): ?string
    {
        if ($this->priceUpdatedAt === null) {
            return null;
        }

        $english = app()->getLocale() === 'en';

        return $this->priceUpdatedAt->copy()
            ->setTimezone(config('app.display_timezone'))
            ->locale($english ? 'en' : 'ar')
            ->translatedFormat($english ? 'j M Y, g:i A' : 'j M Y، g:i A');
    }

    public static function formatPrice(float $amount): string
    {
        return number_format($amount, 2, '.', '');
    }

    /** 12.0 -> "12", 12.5 -> "12.5". */
    public static function formatPercentage(float $percentage): string
    {
        return rtrim(rtrim(number_format($percentage, 1, '.', ''), '0'), '.');
    }
}
