<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class HomeLoanApplyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'loan_purpose' => ['required', 'string', Rule::in([
                'First home purchase',
                'Refinance',
                'Investment property',
                'Construction',
                'Self-employed loan',
                'Low deposit',
                'Debt consolidation',
                'Other',
            ])],
            'property_price' => ['nullable', 'string', 'max:50'],
            'deposit_amount' => ['nullable', 'string', 'max:50'],
            'employment_type' => ['required', 'string', Rule::in([
                'Full-time employed',
                'Part-time employed',
                'Self-employed',
                'Contractor',
                'Retired',
                'Other',
            ])],
            'message' => ['nullable', 'string', 'max:5000'],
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
        ];
    }
}
