<?php

namespace Tests\Unit\Data;

use App\Data\PaymentRequestData;
use App\Enums\ChargeDetails;
use App\Enums\PaymentType;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class PaymentRequestDataTest extends TestCase
{
    use WithFaker;

    public function test_it_maps_validated_input_to_dto(): void
    {
        $reference = $this->faker->bothify('REF-####');
        $date = $this->faker->date('Y-m-d');
        $amount = $this->faker->randomFloat(2, 1, 99999);
        $currency = $this->faker->randomElement(['USD', 'EUR', 'GBP']);
        $senderAccountNumber = $this->faker->numerify('##########');
        $receiverBankCode = $this->faker->bothify('BANK#');
        $receiverAccountNumber = $this->faker->numerify('##########');
        $beneficiaryName = $this->faker->name();
        $notes = [$this->faker->word(), $this->faker->word()];

        $payload = [
            'transfer_info' => [
                'reference' => $reference,
                'date' => $date,
                'amount' => $amount,
                'currency' => $currency,
            ],
            'sender_info' => [
                'account_number' => $senderAccountNumber,
            ],
            'receiver_info' => [
                'bank_code' => $receiverBankCode,
                'account_number' => $receiverAccountNumber,
                'beneficiary_name' => $beneficiaryName,
            ],
            'notes' => $notes,
            'payment_type' => PaymentType::SALARY->value,
            'charge_details' => ChargeDetails::DEBTOR->value,
        ];

        $data = PaymentRequestData::fromArray($payload);

        $this->assertSame($reference, $data->reference);
        $this->assertSame($date, $data->date);
        $this->assertSame((string) $amount, $data->amount);
        $this->assertSame($currency, $data->currency);
        $this->assertSame($senderAccountNumber, $data->senderAccountNumber);
        $this->assertSame($receiverBankCode, $data->receiverBankCode);
        $this->assertSame($receiverAccountNumber, $data->receiverAccountNumber);
        $this->assertSame($beneficiaryName, $data->receiverBeneficiaryName);
        $this->assertSame($notes, $data->notes);
        $this->assertSame(PaymentType::SALARY, $data->paymentType);
        $this->assertSame(ChargeDetails::DEBTOR, $data->chargeDetails);
    }

    public function test_it_uses_defaults_for_optional_fields(): void
    {
        $reference = $this->faker->bothify('REF-####');
        $date = $this->faker->date('Y-m-d');
        $amount = $this->faker->randomFloat(2, 1, 99999);
        $currency = $this->faker->randomElement(['USD', 'EUR', 'GBP']);
        $senderAccountNumber = $this->faker->numerify('##########');
        $receiverBankCode = $this->faker->bothify('BANK#');
        $receiverAccountNumber = $this->faker->numerify('##########');
        $beneficiaryName = $this->faker->name();

        $payload = [
            'transfer_info' => [
                'reference' => $reference,
                'date' => $date,
                'amount' => $amount,
                'currency' => $currency,
            ],
            'sender_info' => [
                'account_number' => $senderAccountNumber,
            ],
            'receiver_info' => [
                'bank_code' => $receiverBankCode,
                'account_number' => $receiverAccountNumber,
                'beneficiary_name' => $beneficiaryName,
            ],
        ];

        $data = PaymentRequestData::fromArray($payload);

        $this->assertSame([], $data->notes);
        $this->assertSame(PaymentType::default(), $data->paymentType);
        $this->assertSame(ChargeDetails::default(), $data->chargeDetails);
    }
}
