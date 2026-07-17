<?php

namespace App\Http\Controllers\PaymentRequests;

use App\Data\PaymentRequestData;
use App\Http\Controllers\Concerns\ReturnsXmlResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\PaymentRequests\GeneratePaymentRequestXmlRequest;
use App\Services\PaymentRequests\GeneratePaymentRequestXmlService;
use Symfony\Component\HttpFoundation\Response;

final class GeneratePaymentRequestXmlController extends Controller
{
    use ReturnsXmlResponse;

    public function __invoke(
        GeneratePaymentRequestXmlRequest $request,
        GeneratePaymentRequestXmlService $service,
    ): Response {
        $paymentRequestData = PaymentRequestData::fromArray($request->validated());
        $xml = $service->generate($paymentRequestData);

        return $this->xmlResponse($xml);
    }
}
