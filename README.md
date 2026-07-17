## Sending Money Flow

The sending-money flow is responsible only for generating the standard XML payment request message.

Communication with the bank and tracking transfer status are outside the scope of this app.

The current implementation assumes that the application receives a normalized request structure. In the future, if different senders provide different request formats, a sender-specific normalization layer can be added before generating the XML.

### Current Flow

```mermaid
flowchart TD
    A[Client sends normalized transfer request] --> B[Validate request data]
    B --> C[Create internal payment request data]
    C --> D[Generate standard XML payment request]
    D --> E[Return XML response]
```

### Current Flow With Responsibilities

```mermaid
flowchart TD
    A[HTTP Request] --> B[Request Validation]

    B -->|Valid request| C[Payment Request Data]
    B -->|Invalid request| F[Return validation error]

    C --> D[XML Generator]
    D --> E[PaymentRequestMessage XML]

    E --> G[Return XML response]
```

### Future Extension: Sender-Specific Normalization

```mermaid
flowchart TD
    A[Sender request] --> B{Identify sender}

    B --> C[EgBank normalizer]
    B --> D[NBE normalizer]
    B --> E[Other sender normalizer]

    C --> F[Normalized payment request data]
    D --> F
    E --> F

    F --> G[Validate normalized data]
    G --> H[Generate standard XML payment request]
    H --> I[Return XML response]
```

### Design Goal

```mermaid
flowchart LR
    A[Changing sender formats] --> B[Normalizer layer]
    B --> C[Internal payment request data]
    C --> D[XML generator]

    D -. should not change .-> E[Standard XML output]
```

The main goal is to keep the XML generation logic independent from sender-specific request formats.

If sender request formats change in the future, only the normalization layer should change. The XML generator should continue receiving the same internal payment request data structure.

## Sending Money Sequence Diagram

```mermaid
sequenceDiagram
    actor Client

    participant Route as API Route
    participant Controller as GeneratePaymentRequestXmlController
    participant FormRequest as GeneratePaymentRequestXmlRequest
    participant Data as PaymentRequestData
    participant Service as GeneratePaymentRequestXmlService
    participant Generator as PaymentRequestXmlGenerator
    participant Response as XmlResponse

    Client->>Route: POST /api/payment-requests/xml
    Route->>FormRequest: Validate request payload

    alt Invalid request
        FormRequest-->>Client: 422 Validation Error
    else Valid request
        Route->>Controller: Forward validated request
        Controller->>FormRequest: validated()
        FormRequest-->>Controller: Validated payment request data

        Controller->>Data: fromArray(validatedData)
        Data-->>Controller: PaymentRequestData

        Controller->>Service: generate(paymentRequestData)
        Service->>Generator: generate(paymentRequestData)

        Generator-->>Service: SimpleXMLElement
        Service-->>Controller: SimpleXMLElement

        Controller->>Response: xmlResponse(SimpleXMLElement|string)
        Response-->>Client: 200 application/xml
    end
```

## API Contract

- `POST /api/payment-requests/xml`
- Content-Type: `application/json`
- Success response: `200` with `Content-Type: application/xml; charset=UTF-8`

Required input:
- `transfer_info.reference`
- `transfer_info.date` (`Y-m-d`)
- `transfer_info.amount`
- `transfer_info.currency` (3 chars)
- `sender_info.account_number`
- `receiver_info.bank_code`
- `receiver_info.account_number`
- `receiver_info.beneficiary_name`

Optional input:
- `notes` (array of strings)
- `payment_type` (enum, default `99`)
- `charge_details` (enum, default `SHA`)

Conditional XML nodes:
- `Notes` only when notes exist
- `PaymentType` only when value is not default (`99`)
- `ChargeDetails` only when value is not default (`SHA`)

### Sample Request

```bash
curl --request POST http://localhost:8000/api/payment-requests/xml \
    --header "Accept: application/xml" \
    --header "Content-Type: application/json" \
    --data '{
        "transfer_info": {
            "reference": "REF-1234",
            "date": "2026-07-17",
            "amount": 1250.75,
            "currency": "USD"
        },
        "sender_info": {
            "account_number": "1234567890"
        },
        "receiver_info": {
            "bank_code": "BANK001",
            "account_number": "0987654321",
            "beneficiary_name": "Jane Doe"
        },
        "notes": [
            "July salary payment"
        ],
        "payment_type": "01",
        "charge_details": "BEN"
    }'
```

### Sample Response

Status: `200 OK`

Content-Type: `application/xml; charset=UTF-8`

```xml
<?xml version="1.0"?>
<PaymentRequestMessage>
    <TransferInfo>
        <Reference>REF-1234</Reference>
        <Date>2026-07-17</Date>
        <Amount>1250.75</Amount>
        <Currency>USD</Currency>
    </TransferInfo>
    <SenderInfo>
        <AccountNumber>1234567890</AccountNumber>
    </SenderInfo>
    <ReceiverInfo>
        <BankCode>BANK001</BankCode>
        <AccountNumber>0987654321</AccountNumber>
        <BeneficiaryName>Jane Doe</BeneficiaryName>
    </ReceiverInfo>
    <Notes>
        <Note>July salary payment</Note>
    </Notes>
    <PaymentType>01</PaymentType>
    <ChargeDetails>BEN</ChargeDetails>
</PaymentRequestMessage>
```
