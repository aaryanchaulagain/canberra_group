<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        // Never trust client-supplied routing / privilege fields.
        foreach ([
            'owner_email',
            'recipient_email',
            'notification_email',
            'notification_recipient',
            'site_key',
            'source_host',
            'status',
            'reviewed_by',
        ] as $untrusted) {
            $this->getInputSource()->remove($untrusted);
        }

        if (! $this->filled('name') && ($this->filled('first_name') || $this->filled('last_name'))) {
            $this->merge([
                'name' => trim(($this->input('first_name') ?? '').' '.($this->input('last_name') ?? '')),
            ]);
        }

        if (! $this->filled('service_interested') && $this->filled('finance_type')) {
            $this->merge([
                'service_interested' => $this->input('finance_type'),
            ]);
        }

        if (! $this->filled('service_interested') && $this->filled('asset_type')) {
            $this->merge([
                'service_interested' => $this->input('asset_type'),
            ]);
        }

        if (! $this->filled('company') && $this->filled('business_name')) {
            $this->merge([
                'company' => $this->input('business_name'),
            ]);
        }

        if ($this->filled('asset_description') && ! $this->filled('message')) {
            $this->merge([
                'message' => 'Asset description: '.$this->input('asset_description'),
            ]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'first_name' => ['nullable', 'string', 'max:80'],
            'last_name' => ['nullable', 'string', 'max:80'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'company' => ['nullable', 'string', 'max:200'],
            'business_name' => ['nullable', 'string', 'max:200'],
            'abn' => ['nullable', 'string', 'max:20'],
            'service_interested' => ['nullable', 'string', 'max:200'],
            'finance_type' => ['nullable', 'string', 'max:200'],
            'service_slug' => ['nullable', 'string', 'max:120'],
            'asset_type' => ['nullable', 'string', 'max:200'],
            'asset_description' => ['nullable', 'string', 'max:500'],
            'asset_condition' => ['nullable', 'string', 'max:40'],
            'estimated_purchase_price' => ['nullable', 'string', 'max:80'],
            'deposit_contribution' => ['nullable', 'string', 'max:80'],
            'business_trading_time' => ['nullable', 'string', 'max:80'],
            'business_stage' => ['nullable', 'string', 'max:80'],
            'preferred_contact_method' => ['nullable', 'string', 'max:80'],
            'best_time_to_contact' => ['nullable', 'string', 'max:80'],
            'subject' => ['nullable', 'string', 'max:200'],
            'message' => ['required', 'string', 'max:5000'],
            'hp_check' => ['nullable', 'string', 'max:0'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'hp_check.max' => __('Unable to process your request. Please try again.'),
            'message.required' => __('Please enter a short message so we know how to help.'),
        ];
    }
}
