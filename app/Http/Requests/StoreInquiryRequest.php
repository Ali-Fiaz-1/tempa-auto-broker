<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreInquiryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'vehicle_id' => ['nullable', 'integer', 'exists:vehicles,id'],
            'service_type' => ['nullable', Rule::in(array_keys(config('broker.service_type_options')))],

            'full_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['required', 'string', 'max:40'],
            'zip' => ['nullable', 'string', 'max:20'],
            'preferred_contact' => ['nullable', Rule::in(['phone', 'email', 'text'])],
            'contact_time' => ['nullable', 'string', 'max:40'],

            'make' => ['nullable', 'string', 'max:60'],
            'model' => ['nullable', 'string', 'max:60'],
            'year_min' => ['nullable', 'integer', 'between:1980,2030'],
            'year_max' => ['nullable', 'integer', 'between:1980,2030'],
            'body_type' => ['nullable', 'string', 'max:40'],
            'mileage_max' => ['nullable', 'integer', 'min:0', 'max:500000'],
            'transmission' => ['nullable', 'string', 'max:30'],
            'fuel_type' => ['nullable', 'string', 'max:30'],
            'color' => ['nullable', 'string', 'max:50'],
            'budget_min' => ['nullable', 'numeric', 'min:0', 'max:1000000'],
            'budget_max' => ['nullable', 'numeric', 'min:0', 'max:1000000'],

            'financing' => ['sometimes', 'boolean'],
            'buy_here_pay_here' => ['sometimes', 'boolean'],
            'lease' => ['sometimes', 'boolean'],
            'credit_restoration' => ['sometimes', 'boolean'],
            'trade_in' => ['sometimes', 'boolean'],
            'trade_in_details' => ['nullable', 'string', 'max:255'],
            'employment_status' => ['nullable', Rule::in(array_keys(config('broker.employment_statuses')))],
            'monthly_income' => ['nullable', 'numeric', 'min:0', 'max:1000000'],
            'credit_band' => ['nullable', Rule::in(array_keys(config('broker.credit_bands')))],
            'down_payment' => ['nullable', 'numeric', 'min:0', 'max:1000000'],
            'timeframe' => ['nullable', Rule::in(array_keys(config('broker.timeframes')))],

            'message' => ['nullable', 'string', 'max:2000'],

            // Honeypot. Must stay empty.
            'company_website' => ['nullable', 'size:0'],
        ];
    }

    public function prepareForValidation(): void
    {
        foreach (['financing', 'buy_here_pay_here', 'lease', 'credit_restoration', 'trade_in'] as $flag) {
            $this->merge([$flag => $this->boolean($flag)]);
        }
    }

    public function messages(): array
    {
        return [
            'company_website.size' => 'Spam check failed. Please try again.',
        ];
    }
}
