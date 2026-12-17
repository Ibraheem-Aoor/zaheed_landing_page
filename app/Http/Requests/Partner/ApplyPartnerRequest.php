<?php

namespace App\Http\Requests\Partner;

use Illuminate\Foundation\Http\FormRequest;

class ApplyPartnerRequest extends FormRequest
{
    /**
     * The only upload fields we accept and store. Anything else in the request is ignored.
     */
    public const FILE_FIELDS = [
        'commercial_no_file',
        'vat_no_file',
        'iban_file',
        'other_file_1',
        'other_file_2',
    ];

    /**
     * `mimes` checks the file's real content type (not the client's name/extension),
     * so "shell.php", "shell.php.jpg" with a PHP body and ".phtml" are all rejected.
     */
    private const FILE_RULE = 'file|mimes:pdf,jpg,jpeg,png|max:5120';

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return
            [
                // step 1
                'store_name_en' => 'required',
                'store_name_ar' => 'required',
                'category_id' => 'required',
                'number_of_branches' => 'nullable|integer',
                'city_id' => 'required',
                'username_en' => 'nullable|string|max:255',
                'username_ar' => 'nullable|string|max:255',
                'email' => 'nullable|email|max:255',
                // step 2
                'company_name_en' => 'nullable|string',
                'company_name_ar' => 'required',
                'commercial_register' => 'nullable|string',
                'tax_number' => 'nullable|integer',
                'bank_id' => 'nullable|integer',
                'iban' => 'nullable|string',
                'company_email' => 'required|email',
                'company_phone' => 'required',
                'name' => 'required|string',
                'position' => 'nullable|string',
                // step 3
                'commercial_no_file' => 'required|' . self::FILE_RULE,
                'vat_no_file' => 'nullable|' . self::FILE_RULE,
                'iban_file' => 'nullable|' . self::FILE_RULE,
                'other_file_1' => 'nullable|' . self::FILE_RULE,
                'other_file_2' => 'nullable|' . self::FILE_RULE,
            ];
    }

    public function messages(): array
    {
        return [
            '*.mimes' => __('general.partner_registration.file_type'),
            '*.max' => __('general.partner_registration.file_size'),
        ];
    }

    public function attributes(): array
    {
        return __('general.partner_registration.file_fields');
    }
}
