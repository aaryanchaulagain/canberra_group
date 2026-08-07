<?php

namespace App\Http\Requests;

class AssetFinanceContactRequest extends ContactRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'first_name' => ['required', 'string', 'max:80'],
            'last_name' => ['required', 'string', 'max:80'],
            'phone' => ['required', 'string', 'max:30'],
            'asset_type' => ['required', 'string', 'max:200'],
            'asset_condition' => ['nullable', 'string', 'max:40'],
            'estimated_purchase_price' => ['nullable', 'string', 'max:80'],
            'deposit_contribution' => ['nullable', 'string', 'max:80'],
            'business_trading_time' => ['nullable', 'string', 'max:80'],
            'preferred_contact_method' => ['nullable', 'string', 'max:80'],
            'best_time_to_contact' => ['nullable', 'string', 'max:80'],
            'privacy_consent' => ['accepted'],
        ]);
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return array_merge(parent::messages(), [
            'first_name.required' => __('Please enter your first name.'),
            'last_name.required' => __('Please enter your last name.'),
            'phone.required' => __('Please enter a phone number so we can contact you.'),
            'asset_type.required' => __('Please select what you are looking to finance.'),
            'privacy_consent.accepted' => __('Please acknowledge the Privacy Policy to continue.'),
        ]);
    }
}
