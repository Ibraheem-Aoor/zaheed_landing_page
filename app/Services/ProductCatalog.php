<?php

namespace App\Services;

use App\Models\AffiliateProduct;
use App\Models\DigitalProduct;
use App\Support\ProductCard;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class ProductCatalog
{
    private const CACHE_TTL = 1800;

    /**
     * Every product shown on the products page: our own first, then affiliate ones.
     *
     * @return Collection<int, ProductCard>
     */
    public function all(): Collection
    {
        return $this->ownProducts()->concat($this->affiliateProducts())->values();
    }

    /**
     * Our own (Zaheed) digital products.
     *
     * Models are cached (not cards) so each request still resolves the
     * translation for the current locale.
     *
     * @return Collection<int, ProductCard>
     */
    public function ownProducts(): Collection
    {
        $products = Cache::remember('products_page.digital_products.v2', self::CACHE_TTL, function () {
            return DigitalProduct::query()
                ->select('id', 'name', 'description', 'original_price', 'discounted_price', 'discount_percentage', 'currency', 'thumbnail_path')
                ->with('digitalProductTranslations')
                ->where('status', 'active')
                ->whereNull('deleted_at')
                ->latest('id')
                ->get();
        });

        return $products->map(fn (DigitalProduct $product) => ProductCard::fromDigitalProduct($product))->values();
    }

    /**
     * Affiliate products (Amazon, later noon) from the shared affiliate_products table.
     *
     * Cached briefly; whether a price is still fresh enough to show is decided
     * on every request from its price_updated_at, so caching never extends it.
     *
     * @return Collection<int, ProductCard>
     */
    public function affiliateProducts(): Collection
    {
        $products = Cache::remember('products_page.affiliate_products', 300, function () {
            return AffiliateProduct::query()
                ->active()
                ->ordered()
                ->get();
        });

        // affiliate_url is rendered straight into href: only allow http(s) links
        // (a "javascript:" URL in the shared DB would otherwise run on our page).
        return $products
            ->filter(fn (AffiliateProduct $product) => is_string($product->affiliate_url)
                && preg_match('#^https?://[^\s]+$#i', trim($product->affiliate_url)) === 1)
            ->map(fn (AffiliateProduct $product) => ProductCard::fromAffiliate($product))
            ->values();
    }
}
