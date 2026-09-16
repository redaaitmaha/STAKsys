<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
            'avatar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
            'logo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
            'brand_name' => ['nullable', 'string', 'max:255'],
            'brand_address' => ['nullable', 'string', 'max:255'],
            'brand_phone' => ['nullable', 'string', 'max:50'],
            'currency' => ['nullable', 'string', 'size:3', Rule::in(['MAD', 'USD', 'EUR', 'GBP', 'CHF', 'CAD', 'AUD', 'JPY', 'CNY', 'AED', 'SAR', 'TND', 'DZD', 'EGP'])],
            'tax_id' => ['nullable', 'string', 'max:100'],
            'bank_details' => ['nullable', 'string', 'max:500'],
        ];
    }
}
