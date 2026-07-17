<?php

namespace App\Data;

use App\Enums\ChargeDetails;
use App\Enums\PaymentType;

final readonly class PaymentRequestData
{
    /**
     * @param string[] $notes
     */
    public function __construct(
        public string $reference,
        public string $date,
        public string $amount,
        public string $currency,
        public string $senderAccountNumber,
        public string $receiverBankCode,
        public string $receiverAccountNumber,
        public string $receiverBeneficiaryName,
        public array $notes,
        public PaymentType $paymentType,
        public ChargeDetails $chargeDetails,
    ) {
    }

    /**
     * @param array<string, mixed> $validated
     */
    public static function fromArray(array $validated): self
    {
        $transfer = $validated['transfer_info'];
        $sender = $validated['sender_info'];
        $receiver = $validated['receiver_info'];

        return new self(
            reference: $transfer['reference'],
            date: $transfer['date'],
            amount: (string) $transfer['amount'],
            currency: $transfer['currency'],
            senderAccountNumber: $sender['account_number'],
            receiverBankCode: $receiver['bank_code'],
            receiverAccountNumber: $receiver['account_number'],
            receiverBeneficiaryName: $receiver['beneficiary_name'],
            notes: $validated['notes'] ?? [],
            paymentType: isset($validated['payment_type'])
                ? PaymentType::from($validated['payment_type'])
                : PaymentType::default(),
            chargeDetails: isset($validated['charge_details'])
                ? ChargeDetails::from($validated['charge_details'])
                : ChargeDetails::default(),
        );
    }
}
