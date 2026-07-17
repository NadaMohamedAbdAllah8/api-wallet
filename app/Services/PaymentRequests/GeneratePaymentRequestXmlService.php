<?php

namespace App\Services\PaymentRequests;

use App\Data\PaymentRequestData;
use SimpleXMLElement;

final readonly class GeneratePaymentRequestXmlService
{
    public function __construct(private PaymentRequestXmlGenerator $xmlGenerator)
    {
    }

    public function generate(PaymentRequestData $paymentRequestData): SimpleXMLElement
    {
        return $this->xmlGenerator->generate($paymentRequestData);
    }
}
