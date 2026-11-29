<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePaymentOptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'option_type' => 'required|in:bank,upi,card,gateway',
            'account_holder' => 'nullable|string|max:255',
            'bank_name' => 'nullable|string|max:255',
            'account_number' => 'nullable|string|max:120',
            'ifsc_code' => 'nullable|string|max:64',
            'branch_name' => 'nullable|string|max:255',
            'accepted_cards' => 'nullable|string|max:255',
            'upi_id' => 'nullable|string|max:255',
            'qr_code' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
            'remove_qr_code' => 'nullable|boolean',
            'gateway_url' => 'nullable|string|max:500',
            'razorpay_key' => 'nullable|string|max:120',
            'note' => 'nullable|string|max:1000',
            'sort_order' => 'nullable|integer|min:0',
            'status' => 'nullable|boolean',
        ];
    }
}
