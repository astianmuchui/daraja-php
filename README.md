# daraja-php

daraja-php is a PHP library for interacting with the Safaricom Daraja API. It works the same way as [daraja-go](https://github.com/astianmuchui/daraja-go) and uses the same method and payload names. It covers STK push, C2B, B2C, B2B, reversals, balance and status queries, pull transactions and Bill Manager. The library has no external dependencies and handles OAuth2 tokens automatically.

**Author:** Sebastian Muchui
**License:** MIT
**Minimum PHP version:** 8.2

## Installation

```bash
composer require astianmuchui/daraja-php
```

## Configuration

```php
use Daraja\Daraja;

$client = new Daraja(
    consumer_key: 'your_consumer_key',
    consumer_secret: 'your_consumer_secret',
    shortcode: 'your_shortcode',
    passkey: 'your_passkey',
    production: false
);
```

You get these values from the [Safaricom Developer Portal](https://developer.safaricom.co.ke/). The passkey is only needed for STK push.

The library uses the sandbox by default. To switch to production:

```php
$client->Production(true);

$client->SetProductionMode();
```

## Authentication

Every method checks the token before making a request and gets a new one if it has expired. You rarely need to call `Authorize` directly.

```php
[$ok, $errs] = $client->Authorize();

if ($client->IsAuthorized())
{
    echo $client->AccessToken;
}
```

## API methods

Every method returns four values:

```php
[$response, $status, $ok, $errs] = $client->RegisterURLs($payload);
```

- `$response`: the response payload. It is empty when the call fails
- `$status`: the HTTP status. It is `0` when the request was not sent
- `$ok`: `true` when the call succeeded
- `$errs`: a list of error messages

Payloads live in `Daraja\Schema`. Their fields have the same names as in the Daraja documentation, so you can pass them as named arguments.

### STK push

```php
use Daraja\Schema\LipaNaMpesaOnlineRequestPayload;

$timestamp = Daraja::Timestamp();

[$response, $status, $ok, $errs] = $client->LipaNaMpesaOnlinePayment(new LipaNaMpesaOnlineRequestPayload(
    BusinessShortCode: '174379',
    Password: $client->Password($timestamp),
    Timestamp: $timestamp,
    TransactionType: 'CustomerPayBillOnline',
    Amount: '100',
    PartyA: '254708374149',
    PartyB: '174379',
    PhoneNumber: '254708374149',
    CallBackURL: 'https://example.com/payments/callback',
    AccountReference: 'ORDER-001',
    TransactionDesc: 'Payment for order'
));

if ($ok)
{
    echo $response->CheckoutRequestID;
}
```

### Register C2B URLs

```php
use Daraja\Schema\RegisterURLRequestPayload;

[$response, $status, $ok, $errs] = $client->RegisterURLs(new RegisterURLRequestPayload(
    ShortCode: '600996',
    ResponseType: 'Completed',
    ConfirmationURL: 'https://example.com/payments/confirmation',
    ValidationURL: 'https://example.com/payments/validation'
));
```

`ResponseType` decides what happens when your validation URL cannot be reached. `Completed` lets the payment go through and `Cancelled` cancels it. Do not use words like "mpesa" or "safaricom" in the URLs because Safaricom rejects them.

### C2B validation

Safaricom calls the validation URL before a payment completes. You need to ask Safaricom to turn on external validation for your shortcode first.

```php
use Daraja\ResultCode;
use Daraja\Schema\ValidateTransactionPayload;

$payload = ValidateTransactionPayload::From(file_get_contents('php://input'));

$accept = $payload->BillRefNumber !== '';

header('Content-Type: application/json');
echo json_encode($payload->ToResponse(ResultCode::InvalidAccount, $accept));
```

### C2B confirmation

Safaricom calls the confirmation URL once the money has moved.

```php
use Daraja\Schema\C2BConfirmationRequestPayload;

$payload = C2BConfirmationRequestPayload::From(file_get_contents('php://input'));

echo $payload->TransID;
echo $payload->BillRefNumber;
echo $payload->FirstName;
```

`MSISDN` usually comes masked, for example `2547*****126`. Safaricom can send the same confirmation more than once, so make `TransID` unique in your database.

### Result callbacks

```php
use Daraja\Schema\CallbackPayload;

$payload = CallbackPayload::From(file_get_contents('php://input'));

if ($payload->Result->ResultCode === '0')
{
    echo $payload->Result->ResultParameters->ResultParameter->Get('TransactionAmount');
}
```

Safaricom sends some values as numbers and some lists as a single item. The library accepts both.

### Security credential

```php
use Daraja\Security;

$credential = Security::GenerateSecurityCredentialFromFile('initiator_password', 'ProductionCertificate.cer');
```

### All methods

| Method | Payload |
| ------ | ------- |
| `LipaNaMpesaOnlinePayment` | `LipaNaMpesaOnlineRequestPayload` |
| `QueryOnlineTransactionStatus` | `OnlineTransactionQueryPayload` |
| `RegisterURLs` | `RegisterURLRequestPayload` |
| `B2CPaymentRequest` | `B2CPaymentRequestPayload` |
| `B2BPaymentRequest` | `B2BPaymentRequestPayload` |
| `BusinessToPaybillTransaction` | `BusinessToPaybillTransactionRequestPayload` |
| `BusinessToBuyGoodsTransaction` | `BusinessToBuyGoodsTransactionRequestPayload` |
| `InitiateB2CAccountTopUp` | `B2CAccountTopUpRequestPayload` |
| `InitiateB2PochiPayment` | `B2PochiPaymentRequestPayload` |
| `InitiateB2BExpressCheckout` | `B2BEpressCheckoutRequestPayload` |
| `ReverseTransaction` | `ReversalRequestPayload` |
| `QueryTransactionStatus` | `QueryTransactionStatusRequestPayload` |
| `QueryAccountBalance` | `AccountBalanceQueryRequestPayload` |
| `RemitTax` | `RemitKRARequestPayload` |
| `RegisterPullTransactions` | `RegisterPullTransactionsRequestPayload` |
| `QueryPullTransactions` | `QueryPullTransactionsRequestPayload` |
| `BillManagerOptIn` | `BillManagerOptInRequestPayload` |
| `BillManagerUpdateOptInDetails` | `BillManagerUpdateOptInDetailsRequestPayload` |
| `BillManagerSendSingleInvoice` | `BillManagerSingleInvoiceRequestPayload` |
| `BillManagerSendBulkInvoice` | a list of `BillManagerSingleInvoiceRequestPayload` |
| `BillManagerReconcilePayment` | `BillManagerPaymentReconcilRequestPayload` |
| `BillManagerAcknowledgePayment` | `BillManagerReceiptAcknowledgementPayload` and the URL |
| `BillManagerCancelSingleInvoice` | `BillManagerCancelInvoiceRequestPayload` |
| `BillManagerBulkCancelInvoices` | a list of `BillManagerCancelInvoiceRequestPayload` |

## Result codes

| Constant | Value | Description |
| -------- | ----- | ----------- |
| `ResultCode::Accepted` | `0` | Accepted |
| `ResultCode::InvalidMSISDN` | `C2B00011` | Invalid MSISDN |
| `ResultCode::InvalidAccount` | `C2B00012` | Invalid Account Number |
| `ResultCode::InvalidAmount` | `C2B00013` | Invalid Amount |
| `ResultCode::InvalidKYC` | `C2B00014` | Invalid KYC Details |
| `ResultCode::InvalidShortcode` | `C2B00015` | Invalid Shortcode |
| `ResultCode::OtherError` | `C2B00016` | Other Error |

`Daraja::GetResultDesc($code)` returns the description.

## Testing your own code

Pass your own `Daraja\Http\Transport` to the client to test without calling Safaricom.

```php
$client = new Daraja(consumer_key: 'key', consumer_secret: 'secret', transport: new FakeTransport());
```

## Running the tests

```bash
composer install
composer test
```
