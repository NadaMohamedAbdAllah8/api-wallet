<?php

namespace App\Http\Requests\PaymentRequests;

use App\Enums\ChargeDetails;
use App\Enums\PaymentType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GeneratePaymentRequestXmlRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>|string>
     */
    public function rules(): array
    {
        return [
            'transfer_info' => ['required', 'array'],
            'transfer_info.reference' => ['required', 'string'],
            'transfer_info.date' => ['required', 'date_format:Y-m-d'],
            'transfer_info.amount' => ['required', 'numeric'],
            'transfer_info.currency' => ['required', 'string', 'size:3'],

            'sender_info' => ['required', 'array'],
            'sender_info.account_number' => ['required', 'string'],

            'receiver_info' => ['required', 'array'],
            'receiver_info.bank_code' => ['required', 'string'],
            'receiver_info.account_number' => ['required', 'string'],
            'receiver_info.beneficiary_name' => ['required', 'string'],

            'notes' => ['sometimes', 'array'],
            'notes.*' => ['string'],
            'payment_type' => ['sometimes', 'string', Rule::enum(PaymentType::class)],
            'charge_details' => ['sometimes', 'string', Rule::enum(ChargeDetails::class)],
        ];
    }
}
