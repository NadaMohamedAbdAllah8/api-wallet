<?php

namespace App\Services\PaymentRequests;

use App\Data\PaymentRequestData;
use App\Enums\ChargeDetails;
use App\Enums\PaymentType;
use SimpleXMLElement;

final class PaymentRequestXmlGenerator
{
    public function generate(PaymentRequestData $paymentRequestData): SimpleXMLElement
    {
        $xml = new SimpleXMLElement('<PaymentRequestMessage/>');

        $transferInfo = $xml->addChild('TransferInfo');
        $transferInfo->addChild('Reference', htmlspecialchars($paymentRequestData->reference, ENT_XML1));
        $transferInfo->addChild('Date', htmlspecialchars($paymentRequestData->date, ENT_XML1));
        $transferInfo->addChild('Amount', htmlspecialchars($paymentRequestData->amount, ENT_XML1));
        $transferInfo->addChild('Currency', htmlspecialchars($paymentRequestData->currency, ENT_XML1));

        $senderInfo = $xml->addChild('SenderInfo');
        $senderInfo->addChild('AccountNumber', htmlspecialchars($paymentRequestData->senderAccountNumber, ENT_XML1));

        $receiverInfo = $xml->addChild('ReceiverInfo');
        $receiverInfo->addChild('BankCode', htmlspecialchars($paymentRequestData->receiverBankCode, ENT_XML1));
        $receiverInfo->addChild('AccountNumber', htmlspecialchars($paymentRequestData->receiverAccountNumber, ENT_XML1));
        $receiverInfo->addChild('BeneficiaryName', htmlspecialchars($paymentRequestData->receiverBeneficiaryName, ENT_XML1));

        if ($paymentRequestData->notes !== []) {
            $notes = $xml->addChild('Notes');

            foreach ($paymentRequestData->notes as $note) {
                $notes->addChild('Note', htmlspecialchars($note, ENT_XML1));
            }
        }

        if ($paymentRequestData->paymentType !== PaymentType::default()) {
            $xml->addChild('PaymentType', htmlspecialchars($paymentRequestData->paymentType->value, ENT_XML1));
        }

        if ($paymentRequestData->chargeDetails !== ChargeDetails::default()) {
            $xml->addChild('ChargeDetails', htmlspecialchars($paymentRequestData->chargeDetails->value, ENT_XML1));
        }

        return $xml;
    }
}
