<?php

namespace App\Http\Requests;

class AssetFinanceQuoteRequest extends ContactRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'first_name' => ['required', 'string', 'max:80'],
            'last_name' => ['required', 'string', 'max:80'],
            'asset_type' => ['required', 'string', 'max:200'],
            'privacy_consent' => ['accepted'],
        ]);
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return array_merge(parent::messages(), [
            'privacy_consent.accepted' => __('Please confirm you agree to be contacted regarding your enquiry.'),
        ]);
    }
}
