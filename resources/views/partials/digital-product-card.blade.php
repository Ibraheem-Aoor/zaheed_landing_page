{{-- @var \App\Support\ProductCard $product --}}
<a class="box-product-card" href="{{ $product->url }}"
    @if ($product->isAffiliate()) target="_blank" rel="nofollow sponsored noopener" @endif
    aria-label="{{ $product->name }}">
    {{-- Fixed-ratio frame: own artwork fills it; store photos are fitted inside, never cropped or upscaled --}}
    <div class="product-media @if ($product->isAffiliate()) product-media--fit @endif">
        @if ($product->image)
            <img class="image-product" src="{{ $product->image }}" alt="{{ $product->name }}" loading="lazy" decoding="async" />
        @else
            <div class="digital-product-placeholder">
                <span class="bx bx-gift"></span>
            </div>
        @endif
    </div>

    @if ($product->discountPercentage)
        <div class="pos-cat-product">
            <span class="bx bx-minus"></span>
            <span>{{ \App\Support\ProductCard::formatPercentage($product->discountPercentage) }}</span>
            {{-- the % sign is this icon, so the number has none --}}
            <img src="{{ asset('assets/img/Frame 20636.svg') }}" alt="%" />
        </div>
    @endif

    @if ($product->isAffiliate())
        <span class="product-source-chip product-source--{{ $product->source }}"
            title="{{ __('general.products_page.sold_on', ['platform' => $product->platformName()]) }}">
            <span class="bx {{ $product->platformIcon() }}"></span>
            {{ $product->platformName() ?: __('general.products_page.partner_offer') }}
        </span>
    @endif

    <div class="content-product">
        <div class="product-title" title="{{ $product->name }}">{{ $product->name }}</div>
        <p class="digital-product-desc">{{ $product->description }}</p>

        <div class="price-product">
            @if ($product->hasPrice())
                @if ($product->hasDiscount())
                    <div class="price-meta">
                        <span class="price-old">{{ \App\Support\ProductCard::formatPrice($product->listPrice) }} @include('partials.currency', ['code' => $product->currency])</span>
                        <span class="price-save">
                            <span class="bx bx-purchase-tag"></span>
                            {{ __('general.sec_product.save') }} {{ \App\Support\ProductCard::formatPrice($product->savings()) }} @include('partials.currency', ['code' => $product->currency])
                        </span>
                    </div>
                @endif
                <div class="price-now">{{ \App\Support\ProductCard::formatPrice($product->price) }} @include('partials.currency', ['code' => $product->currency])</div>
            @else
                <div class="price-unavailable">
                    <span class="bx bx-info-circle"></span>
                    {{ __('general.products_page.check_price', ['platform' => $product->platformName() ?: __('general.products_page.partner_offer')]) }}
                </div>
            @endif
        </div>

        @if ($product->priceUpdatedAtLabel())
            {{-- Required by Amazon whenever a price is shown --}}
            <p class="price-notice">
                <strong>{{ __('general.products_page.price_as_of', ['time' => $product->priceUpdatedAtLabel()]) }}</strong>
                {{ __('general.products_page.price_notice', ['platform' => $product->platformName()]) }}
            </p>
        @endif

        @if ($product->isAffiliate())
            <span class="product-cta product-source--{{ $product->source }}">
                <span class="bx {{ $product->platformIcon() }} product-cta-logo"></span>
                {{ __('general.products_page.view_on', ['platform' => $product->platformName() ?: __('general.products_page.partner_offer')]) }}
                <span class="bx bx-link-external product-cta-arrow"></span>
            </span>
        @endif
    </div>
</a>
