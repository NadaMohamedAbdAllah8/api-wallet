<?php

namespace Tests\Unit\Services\PaymentRequests;

use App\Data\PaymentRequestData;
use App\Enums\ChargeDetails;
use App\Enums\PaymentType;
use App\Services\PaymentRequests\PaymentRequestXmlGenerator;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class PaymentRequestXmlGeneratorTest extends TestCase
{
    use WithFaker;

    public function test_it_generates_full_xml_payload(): void
    {
        $reference = $this->faker->bothify('REF-####');
        $date = $this->faker->date('Y-m-d');
        $amount = (string) $this->faker->randomFloat(2, 10, 99999);
        $currency = $this->faker->randomElement(['USD', 'EUR', 'GBP']);
        $senderAccountNumber = $this->faker->numerify('##########');
        $receiverBankCode = $this->faker->bothify('BK###');
        $receiverAccountNumber = $this->faker->numerify('##########');
        $beneficiaryName = $this->faker->name();
        $notes = [$this->faker->sentence(), $this->faker->sentence()];
        $paymentType = PaymentType::SALARY;
        $chargeDetails = ChargeDetails::DEBTOR;

        $data = new PaymentRequestData(
            reference: $reference,
            date: $date,
            amount: $amount,
            currency: $currency,
            senderAccountNumber: $senderAccountNumber,
            receiverBankCode: $receiverBankCode,
            receiverAccountNumber: $receiverAccountNumber,
            receiverBeneficiaryName: $beneficiaryName,
            notes: $notes,
            paymentType: $paymentType,
            chargeDetails: $chargeDetails,
        );

        $xml = (new PaymentRequestXmlGenerator())->generate($data);

        $this->assertSame('PaymentRequestMessage', $xml->getName());
        $this->assertSame($reference, (string) $xml->TransferInfo->Reference);
        $this->assertCount(2, $xml->xpath('//Notes/Note'));
        $this->assertSame($paymentType->value, (string) $xml->PaymentType);
        $this->assertSame($chargeDetails->value, (string) $xml->ChargeDetails);
    }

    public function test_it_omits_notes_node_when_notes_are_empty(): void
    {
        $data = $this->makeData(notes: []);

        $xml = (new PaymentRequestXmlGenerator())->generate($data);

        $this->assertCount(0, $xml->xpath('//Notes'));
    }

    public function test_it_includes_notes_node_when_notes_exist(): void
    {
        $note = $this->faker->sentence();
        $data = $this->makeData(notes: [$note]);

        $xml = (new PaymentRequestXmlGenerator())->generate($data);

        $this->assertCount(1, $xml->xpath('//Notes/Note'));
        $this->assertSame($note, (string) $xml->Notes->Note);
    }

    public function test_it_omits_payment_type_when_default_value_is_used(): void
    {
        $data = $this->makeData(paymentType: PaymentType::default());

        $xml = (new PaymentRequestXmlGenerator())->generate($data);

        $this->assertCount(0, $xml->xpath('//PaymentType'));
    }

    public function test_it_includes_payment_type_when_non_default_value_is_used(): void
    {
        $data = $this->makeData(paymentType: PaymentType::INVOICE);

        $xml = (new PaymentRequestXmlGenerator())->generate($data);

        $this->assertCount(1, $xml->xpath('//PaymentType'));
        $this->assertSame(PaymentType::INVOICE->value, (string) $xml->PaymentType);
    }

    public function test_it_omits_charge_details_when_default_value_is_used(): void
    {
        $data = $this->makeData(chargeDetails: ChargeDetails::default());

        $xml = (new PaymentRequestXmlGenerator())->generate($data);

        $this->assertCount(0, $xml->xpath('//ChargeDetails'));
    }

    public function test_it_includes_charge_details_when_non_default_value_is_used(): void
    {
        $data = $this->makeData(chargeDetails: ChargeDetails::CREDITOR);

        $xml = (new PaymentRequestXmlGenerator())->generate($data);

        $this->assertCount(1, $xml->xpath('//ChargeDetails'));
        $this->assertSame(ChargeDetails::CREDITOR->value, (string) $xml->ChargeDetails);
    }

    public function test_it_escapes_xml_special_characters(): void
    {
        $reference = $this->faker->bothify('REF-####').'&<>';
        $beneficiaryName = $this->faker->name().' & <'.$this->faker->lastName().'>';
        $note = $this->faker->sentence().' <urgent> & review';

        $data = $this->makeData(
            reference: $reference,
            beneficiaryName: $beneficiaryName,
            notes: [$note],
        );

        $xmlString = (new PaymentRequestXmlGenerator())->generate($data)->asXML();

        $this->assertIsString($xmlString);
        $this->assertStringContainsString(htmlspecialchars($reference, ENT_XML1), $xmlString);
        $this->assertStringContainsString(htmlspecialchars($beneficiaryName, ENT_XML1), $xmlString);
        $this->assertStringContainsString(htmlspecialchars($note, ENT_XML1), $xmlString);
    }

    /**
     * @param list<string> $notes
     */
    private function makeData(
        ?string $reference = null,
        ?string $beneficiaryName = null,
        ?array $notes = null,
        ?PaymentType $paymentType = null,
        ?ChargeDetails $chargeDetails = null,
    ): PaymentRequestData {
        return new PaymentRequestData(
            reference: $reference ?? $this->faker->bothify('REF-####'),
            date: $this->faker->date('Y-m-d'),
            amount: (string) $this->faker->randomFloat(2, 1, 100000),
            currency: $this->faker->randomElement(['USD', 'EUR', 'GBP']),
            senderAccountNumber: $this->faker->numerify('##########'),
            receiverBankCode: $this->faker->bothify('BK###'),
            receiverAccountNumber: $this->faker->numerify('##########'),
            receiverBeneficiaryName: $beneficiaryName ?? $this->faker->name(),
            notes: $notes ?? [],
            paymentType: $paymentType ?? PaymentType::default(),
            chargeDetails: $chargeDetails ?? ChargeDetails::default(),
        );
    }
}
