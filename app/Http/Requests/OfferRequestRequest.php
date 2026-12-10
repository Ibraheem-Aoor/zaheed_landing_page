<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OfferRequestRequest extends FormRequest
{
    public const MAX_LINKS = 3;

    public function authorize(): bool
    {
        return true;
    }

    /**
     * Trim inputs, drop empty link rows and normalize Saudi mobile numbers
     * (05…, 5…, +9665…, 009665…, with or without spaces) to +9665XXXXXXXX.
     */
    protected function prepareForValidation(): void
    {
        $links = collect((array) $this->input('links', []))
            ->map(fn ($link) => is_string($link) ? trim($link) : $link)
            ->filter(fn ($link) => $link !== null && $link !== '')
            ->values()
            ->all();

        $phone = preg_replace('/[\s\-()]/', '', (string) $this->input('phone', ''));
        if (preg_match('/^(?:\+?966|00966|0)?(5\d{8})$/', $phone, $match)) {
            $phone = '+966' . $match[1];
        }

        $this->merge([
            'product_name' => trim((string) $this->input('product_name', '')),
            'links' => $links,
            'phone' => $phone !== '' ? $phone : null,
            'email' => trim((string) $this->input('email', '')) ?: null,
        ]);
    }

    public function rules(): array
    {
        return [
            'product_name' => ['required', 'string', 'min:2', 'max:150'],
            'details' => ['nullable', 'string', 'max:2000'],
            'links' => ['array', 'max:' . self::MAX_LINKS],
            'links.*' => ['url:http,https', 'max:500'],
            'name' => ['nullable', 'string', 'max:100'],
            'phone' => ['nullable', 'required_without:email', 'regex:/^\+9665\d{8}$/'],
            'email' => ['nullable', 'required_without:phone', 'email', 'max:191'],
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => __('general.offer_request.errors.phone'),
            'phone.required_without' => __('general.offer_request.errors.contact'),
            'email.required_without' => __('general.offer_request.errors.contact'),
            'links.*.url' => __('general.offer_request.errors.link'),
        ];
    }

    public function attributes(): array
    {
        return [
            'product_name' => __('general.offer_request.fields.product_name'),
            'details' => __('general.offer_request.fields.details'),
            'links' => __('general.offer_request.fields.links'),
            'links.*' => __('general.offer_request.fields.link'),
            'name' => __('general.offer_request.fields.name'),
            'phone' => __('general.offer_request.fields.phone'),
            'email' => __('general.offer_request.fields.email'),
        ];
    }
}
