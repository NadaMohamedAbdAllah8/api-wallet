<?php

namespace Tests\Feature\PaymentRequests;

use App\Enums\ChargeDetails;
use App\Enums\PaymentType;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class GeneratePaymentRequestXmlEndpointTest extends TestCase
{
    use WithFaker;

    public function test_valid_payload_returns_xml_response(): void
    {
        $response = $this->postJson('/api/payment-requests/xml', $this->validPayload());

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $response->assertSee('<PaymentRequestMessage>', false);
    }

    public function test_xml_body_has_expected_nodes(): void
    {
        $payload = $this->validPayload();
        $response = $this->postJson('/api/payment-requests/xml', $payload);

        $response->assertOk();

        $xml = simplexml_load_string($response->getContent());

        $this->assertNotFalse($xml);
        $this->assertSame($payload['transfer_info']['reference'], (string) $xml->TransferInfo->Reference);
        $this->assertSame($payload['sender_info']['account_number'], (string) $xml->SenderInfo->AccountNumber);
        $this->assertSame($payload['receiver_info']['bank_code'], (string) $xml->ReceiverInfo->BankCode);
    }

    public function test_invalid_payload_returns_validation_errors(): void
    {
        $response = $this->postJson('/api/payment-requests/xml', [
            'transfer_info' => ['reference' => 'missing required fields'],
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors([
            'transfer_info.date',
            'transfer_info.amount',
            'transfer_info.currency',
            'sender_info',
            'receiver_info',
        ]);
    }

    public function test_conditional_nodes_are_omitted_for_default_values(): void
    {
        $response = $this->postJson('/api/payment-requests/xml', $this->validPayload([
            'notes' => [],
            'payment_type' => PaymentType::default()->value,
            'charge_details' => ChargeDetails::default()->value,
        ]));

        $response->assertOk();

        $xml = simplexml_load_string($response->getContent());

        $this->assertNotFalse($xml);
        $this->assertCount(0, $xml->xpath('//Notes'));
        $this->assertCount(0, $xml->xpath('//PaymentType'));
        $this->assertCount(0, $xml->xpath('//ChargeDetails'));
    }

    public function test_conditional_nodes_are_included_for_non_default_values(): void
    {
        $response = $this->postJson('/api/payment-requests/xml', $this->validPayload([
            'notes' => ['N1'],
            'payment_type' => PaymentType::INVOICE->value,
            'charge_details' => ChargeDetails::DEBTOR->value,
        ]));

        $response->assertOk();

        $xml = simplexml_load_string($response->getContent());

        $this->assertNotFalse($xml);
        $this->assertCount(1, $xml->xpath('//Notes/Note'));
        $this->assertCount(1, $xml->xpath('//PaymentType'));
        $this->assertCount(1, $xml->xpath('//ChargeDetails'));
        $this->assertSame(PaymentType::INVOICE->value, (string) $xml->PaymentType);
        $this->assertSame(ChargeDetails::DEBTOR->value, (string) $xml->ChargeDetails);
    }

    /**
     * @param array<string, mixed> $override
     * @return array<string, mixed>
     */
    private function validPayload(array $override = []): array
    {
        $payload = array_replace_recursive([
            'transfer_info' => [
                'reference' => $this->faker->bothify('REF-####'),
                'date' => $this->faker->date('Y-m-d'),
                'amount' => $this->faker->randomFloat(2, 1, 99999),
                'currency' => $this->faker->randomElement(['USD', 'EUR', 'GBP']),
            ],
            'sender_info' => [
                'account_number' => $this->faker->numerify('##########'),
            ],
            'receiver_info' => [
                'bank_code' => $this->faker->bothify('BANK###'),
                'account_number' => $this->faker->numerify('##########'),
                'beneficiary_name' => $this->faker->name(),
            ],
            'notes' => [$this->faker->sentence()],
            'payment_type' => PaymentType::SALARY->value,
            'charge_details' => ChargeDetails::CREDITOR->value,
        ], $override);

        foreach (['notes', 'payment_type', 'charge_details'] as $field) {
            if (array_key_exists($field, $override)) {
                $payload[$field] = $override[$field];
            }
        }

        return $payload;
    }
}
