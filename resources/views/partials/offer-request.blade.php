{{--
    "Request an offer" widget. Self-contained: brings its own CSS/JS.
    Usage: @include('partials.offer-request', ['prefill' => $search ?? ''])
--}}
@php
    $maxLinks = \App\Http\Requests\OfferRequestRequest::MAX_LINKS;
@endphp

@once
    @push('css')
        <link rel="stylesheet" href="{{ asset('assets/css/offer-request.css') }}?v=0.01" />
    @endpush
@endonce

<section class="offer-request" id="request-offer">
    <div class="offer-request-card">
        <div class="row g-0">
            <!-- Intro -->
            <div class="col-12 col-lg-5">
                <div class="offer-request-intro">
                    <span class="offer-request-eyebrow">
                        <span class="bx bx-search-alt"></span>
                        {{ __('general.offer_request.eyebrow') }}
                    </span>
                    <h2>{{ __('general.offer_request.title') }}</h2>
                    <p>{{ __('general.offer_request.subtitle') }}</p>

                    <ol class="offer-request-steps">
                        @foreach (__('general.offer_request.steps') as $step)
                            <li>
                                <span class="offer-request-step-num">{{ $loop->iteration }}</span>
                                <div>
                                    <strong>{{ $step['title'] }}</strong>
                                    <span>{{ $step['text'] }}</span>
                                </div>
                            </li>
                        @endforeach
                    </ol>

                    <span class="offer-request-free">
                        <span class="bx bx-check-shield"></span>
                        {{ __('general.offer_request.free_note') }}
                    </span>
                </div>
            </div>

            <!-- Form -->
            <div class="col-12 col-lg-7">
                <div class="offer-request-body">
                    <form class="offer-request-form" id="offer-request-form" method="POST"
                        action="{{ route('offer_requests.store') }}" novalidate>
                        @csrf
                        {{-- honeypot: hidden from people, bots tend to fill it --}}
                        <div class="offer-request-hp" aria-hidden="true">
                            <label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                        </div>

                        <div class="or-field">
                            <label for="or-product-name">
                                {{ __('general.offer_request.fields.product_name') }} <span class="or-required">*</span>
                            </label>
                            <input id="or-product-name" type="text" name="product_name" maxlength="150" required
                                value="{{ $prefill ?? '' }}"
                                placeholder="{{ __('general.offer_request.placeholders.product_name') }}">
                            <div class="or-error" data-error-for="product_name"></div>
                        </div>

                        <div class="or-field">
                            <label for="or-details">
                                {{ __('general.offer_request.fields.details') }}
                                <span class="or-optional">{{ __('general.offer_request.optional') }}</span>
                            </label>
                            <textarea id="or-details" name="details" rows="3" maxlength="2000"
                                placeholder="{{ __('general.offer_request.placeholders.details') }}"></textarea>
                            <div class="or-error" data-error-for="details"></div>
                        </div>

                        <div class="or-field">
                            <label>
                                {{ __('general.offer_request.fields.links') }}
                                <span class="or-optional">{{ __('general.offer_request.optional') }}</span>
                            </label>
                            <div class="or-links" data-max="{{ $maxLinks }}">
                                <div class="or-link-row">
                                    <div class="or-link-input">
                                        <span class="bx bx-link"></span>
                                        <input type="url" name="links[]" maxlength="500" dir="ltr" inputmode="url"
                                            placeholder="{{ __('general.offer_request.placeholders.link') }}"
                                            aria-label="{{ __('general.offer_request.fields.link') }}">
                                    </div>
                                    <button type="button" class="or-link-remove" hidden
                                        aria-label="{{ __('general.offer_request.remove_link') }}">
                                        <span class="bx bx-x"></span>
                                    </button>
                                </div>
                            </div>
                            <div class="or-links-footer">
                                <small>{{ __('general.offer_request.links_hint') }}</small>
                                <button type="button" class="or-link-add">
                                    <span class="bx bx-plus"></span>{{ __('general.offer_request.add_link') }}
                                </button>
                            </div>
                            <div class="or-error" data-error-for="links"></div>
                        </div>

                        <fieldset class="or-contact">
                            <legend>{{ __('general.offer_request.contact_title') }}</legend>
                            <p class="or-contact-hint">{{ __('general.offer_request.contact_hint') }}</p>
                            <div class="row g-3">
                                <div class="col-12 col-md-4">
                                    <div class="or-field">
                                        <label for="or-name">{{ __('general.offer_request.fields.name') }}</label>
                                        <input id="or-name" type="text" name="name" maxlength="100" autocomplete="name"
                                            placeholder="{{ __('general.offer_request.placeholders.name') }}">
                                        <div class="or-error" data-error-for="name"></div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-4">
                                    <div class="or-field">
                                        <label for="or-phone">{{ __('general.offer_request.fields.phone') }}</label>
                                        <input id="or-phone" type="tel" name="phone" maxlength="20" dir="ltr"
                                            inputmode="tel" autocomplete="tel"
                                            placeholder="{{ __('general.offer_request.placeholders.phone') }}">
                                        <div class="or-error" data-error-for="phone"></div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-4">
                                    <div class="or-field">
                                        <label for="or-email">{{ __('general.offer_request.fields.email') }}</label>
                                        <input id="or-email" type="email" name="email" maxlength="191" dir="ltr"
                                            autocomplete="email"
                                            placeholder="{{ __('general.offer_request.placeholders.email') }}">
                                        <div class="or-error" data-error-for="email"></div>
                                    </div>
                                </div>
                            </div>
                        </fieldset>

                        <div class="or-error or-error-general" data-error-for="_general" role="alert"></div>

                        <div class="or-actions">
                            <button type="submit" class="or-submit">
                                <span class="or-submit-label">
                                    <span class="bx bx-send"></span>{{ __('general.offer_request.submit') }}
                                </span>
                                <span class="or-submit-loading">
                                    <span class="or-spinner"></span>{{ __('general.offer_request.sending') }}
                                </span>
                            </button>
                            <small class="or-privacy">
                                <span class="bx bx-lock-alt"></span>{{ __('general.offer_request.privacy') }}
                            </small>
                        </div>
                    </form>

                    <!-- Success state -->
                    <div class="offer-request-success" hidden tabindex="-1">
                        <span class="offer-request-success-icon"><span class="bx bx-check"></span></span>
                        <h3>{{ __('general.offer_request.success_title') }}</h3>
                        <p>{{ __('general.offer_request.success_text') }}</p>
                        <button type="button" class="or-again">
                            <span class="bx bx-plus"></span>{{ __('general.offer_request.success_again') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@once
    @push('js')
        <script>
            (function () {
                var form = document.getElementById('offer-request-form');
                if (!form) return;
                var section = form.closest('.offer-request');
                var success = section.querySelector('.offer-request-success');
                var linksBox = form.querySelector('.or-links');
                var addBtn = form.querySelector('.or-link-add');
                var maxLinks = parseInt(linksBox.dataset.max, 10);
                var messages = {
                    tooMany: @json(__('general.offer_request.errors.too_many')),
                    generic: @json(__('general.offer_request.errors.generic'))
                };

                /* ---- links repeater ---- */
                function syncLinks() {
                    var rows = linksBox.querySelectorAll('.or-link-row');
                    addBtn.hidden = rows.length >= maxLinks;
                    rows.forEach(function (row) {
                        row.querySelector('.or-link-remove').hidden = rows.length === 1;
                    });
                }
                addBtn.addEventListener('click', function () {
                    var rows = linksBox.querySelectorAll('.or-link-row');
                    if (rows.length >= maxLinks) return;
                    var row = rows[0].cloneNode(true);
                    row.querySelector('input').value = '';
                    linksBox.appendChild(row);
                    syncLinks();
                    row.querySelector('input').focus();
                });
                linksBox.addEventListener('click', function (e) {
                    var btn = e.target.closest('.or-link-remove');
                    if (!btn) return;
                    btn.closest('.or-link-row').remove();
                    syncLinks();
                });

                /* ---- errors ---- */
                function clearErrors() {
                    form.querySelectorAll('.or-error').forEach(function (el) { el.textContent = ''; });
                    form.querySelectorAll('[aria-invalid]').forEach(function (el) { el.removeAttribute('aria-invalid'); });
                }
                function showError(key, text) {
                    var field = key.indexOf('links') === 0 ? 'links' : key; // links.0 -> links
                    var box = form.querySelector('[data-error-for="' + field + '"]') ||
                        form.querySelector('[data-error-for="_general"]');
                    if (!box.textContent) box.textContent = text;
                    var input = field === 'links'
                        ? linksBox.querySelectorAll('input')[parseInt(key.split('.')[1], 10) || 0]
                        : form.querySelector('[name="' + field + '"]');
                    if (input) input.setAttribute('aria-invalid', 'true');
                }

                /* ---- submit ---- */
                form.addEventListener('submit', function (e) {
                    e.preventDefault();
                    clearErrors();
                    form.classList.add('is-sending');
                    form.querySelector('.or-submit').disabled = true;

                    fetch(form.action, {
                        method: 'POST',
                        body: new FormData(form),
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                    }).then(function (res) {
                        return res.json().catch(function () { return {}; }).then(function (data) {
                            return { status: res.status, data: data };
                        });
                    }).then(function (r) {
                        if (r.status === 200 && r.data.status) {
                            form.hidden = true;
                            success.hidden = false;
                            success.focus();
                        } else if (r.status === 422 && r.data.errors) {
                            Object.keys(r.data.errors).forEach(function (key) { showError(key, r.data.errors[key][0]); });
                            var first = form.querySelector('[aria-invalid="true"]');
                            if (first) first.focus();
                        } else {
                            showError('_general', r.status === 429 ? messages.tooMany : messages.generic);
                        }
                    }).catch(function () {
                        showError('_general', messages.generic);
                    }).finally(function () {
                        form.classList.remove('is-sending');
                        form.querySelector('.or-submit').disabled = false;
                    });
                });

                /* ---- start over ---- */
                section.querySelector('.or-again').addEventListener('click', function () {
                    form.reset();
                    form.querySelector('[name="product_name"]').value = '';
                    linksBox.querySelectorAll('.or-link-row').forEach(function (row, i) { if (i > 0) row.remove(); });
                    syncLinks();
                    clearErrors();
                    success.hidden = true;
                    form.hidden = false;
                    form.querySelector('[name="product_name"]').focus();
                });

                syncLinks();
            })();
        </script>
    @endpush
@endonce
