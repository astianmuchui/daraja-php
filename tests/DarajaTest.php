<?php

declare(strict_types=1);

namespace Daraja\Tests;

use DateTimeImmutable;
use Daraja\Daraja;
use Daraja\Schema;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use RuntimeException;

final class DarajaTest extends TestCase
{
    private function Client(FakeTransport $transport, bool $production = false): Daraja
    {
        return new Daraja(
            consumer_key: 'key',
            consumer_secret: 'secret',
            shortcode: '174379',
            passkey: 'passkey',
            production: $production,
            transport: $transport,
        );
    }

    public function testItAuthorizesOnceAndSendsTheToken(): void
    {
        $transport = new FakeTransport([[200, '{"ResponseCode":"0","CheckoutRequestID":"ws_CO_1"}'], [200, '{}']]);
        $client = $this->Client($transport);

        [$response, $status, $ok, $errs] = $client->LipaNaMpesaOnlinePayment(new Schema\LipaNaMpesaOnlineRequestPayload(Amount: '100'));
        $client->LipaNaMpesaOnlinePayment(new Schema\LipaNaMpesaOnlineRequestPayload());

        $this->assertTrue($ok);
        $this->assertSame(200, $status);
        $this->assertSame([], $errs);
        $this->assertSame('ws_CO_1', $response->CheckoutRequestID);
        $this->assertSame(1, $transport->Logins);
        $this->assertSame('Basic ' . base64_encode('key:secret'), $transport->Sent[0]['headers']['Authorization']);
        $this->assertSame('Bearer token-1', $transport->Last()['headers']['Authorization']);
    }

    public function testItAuthorizesAgainWhenTheTokenExpires(): void
    {
        $transport = new FakeTransport();
        $client = $this->Client($transport);
        $client->Authorize();
        $this->assertTrue($client->IsAuthorized());

        $client->Expiry = new DateTimeImmutable('-1 second');
        $this->assertFalse($client->IsAuthorized());

        $client->RegisterURLs(new Schema\RegisterURLRequestPayload());
        $this->assertSame(2, $transport->Logins);
    }

    public function testAFailedLoginStopsTheRequest(): void
    {
        $transport = new FakeTransport(login: [400, '{"errorMessage":"Invalid Credentials"}']);

        [$response, $status, $ok, $errs] = $this->Client($transport)->RegisterURLs(new Schema\RegisterURLRequestPayload());

        $this->assertFalse($ok);
        $this->assertSame(0, $status);
        $this->assertSame('', $response->ResponseDescription);
        $this->assertStringContainsString('Invalid Credentials', $errs[0]);
        $this->assertCount(1, $transport->Sent);
    }

    public function testALoginWithoutATokenFails(): void
    {
        [$ok, $errs] = $this->Client(new FakeTransport(login: [200, '{}']))->Authorize();

        $this->assertFalse($ok);
        $this->assertCount(1, $errs);
    }

    #[DataProvider('BadReplies')]
    public function testItReportsFailures(array|RuntimeException $reply, int $expected, string $message): void
    {
        [, $status, $ok, $errs] = $this->Client(new FakeTransport([$reply]))->QueryAccountBalance(new Schema\AccountBalanceQueryRequestPayload());

        $this->assertFalse($ok);
        $this->assertSame($expected, $status);
        $this->assertStringContainsString($message, $errs[0]);
    }

    public static function BadReplies(): array
    {
        return [
            'server error' => [[500, '{"errorMessage":"Down"}'], 500, 'responded 500'],
            'empty error' => [[503, ''], 503, '(empty body)'],
            'not json' => [[200, '<html>'], 200, 'not a JSON object'],
            'network' => [new RuntimeException('daraja: timed out'), 0, 'timed out'],
        ];
    }

    #[DataProvider('Methods')]
    public function testEveryMethodPostsToItsEndpoint(string $method, object|array $payload, string $path, string $response): void
    {
        $transport = new FakeTransport();

        [$out, , $ok] = $this->Client($transport)->$method($payload);

        $this->assertTrue($ok);
        $this->assertInstanceOf($response, $out);
        $this->assertSame('POST', $transport->Last()['method']);
        $this->assertSame('https://sandbox.safaricom.co.ke' . $path, $transport->Last()['url']);
    }

    public static function Methods(): array
    {
        $b2b = '/mpesa/b2b/v1/paymentrequest';
        $bill = '/v1/billmanager-invoice/';

        return [
            ['LipaNaMpesaOnlinePayment', new Schema\LipaNaMpesaOnlineRequestPayload(), '/mpesa/stkpush/v1/processrequest', Schema\LipaNaMpesaOnlinePaymentResponsePayload::class],
            ['QueryOnlineTransactionStatus', new Schema\OnlineTransactionQueryPayload(), '/mpesa/stkpushquery/v1/query', Schema\OnlineTransactionQueryResponsePayload::class],
            ['RegisterURLs', new Schema\RegisterURLRequestPayload(), '/mpesa/c2b/v2/registerurl', Schema\RegisterURLResponsePayload::class],
            ['B2CPaymentRequest', new Schema\B2CPaymentRequestPayload(), '/mpesa/b2c/v1/paymentrequest', Schema\B2CPaymentResponsePayload::class],
            ['B2BPaymentRequest', new Schema\B2BPaymentRequestPayload(), $b2b, Schema\B2BPaymentResponsePayload::class],
            ['BusinessToPaybillTransaction', new Schema\BusinessToPaybillTransactionRequestPayload(), $b2b, Schema\GenericResponse::class],
            ['BusinessToBuyGoodsTransaction', new Schema\BusinessToBuyGoodsTransactionRequestPayload(), $b2b, Schema\GenericResponse::class],
            ['InitiateB2CAccountTopUp', new Schema\B2CAccountTopUpRequestPayload(), $b2b, Schema\GenericResponse::class],
            ['InitiateB2PochiPayment', new Schema\B2PochiPaymentRequestPayload(), '/mpesa/b2pochi/v1/paymentrequest', Schema\GenericResponse::class],
            ['InitiateB2BExpressCheckout', new Schema\B2BEpressCheckoutRequestPayload(), '/v1/ussdpush/get-msisdn', Schema\B2BExpressCheckoutResponsePayload::class],
            ['ReverseTransaction', new Schema\ReversalRequestPayload(), '/mpesa/reversal/v1/request', Schema\ReversalResponsePayload::class],
            ['QueryTransactionStatus', new Schema\QueryTransactionStatusRequestPayload(), '/mpesa/transactionstatus/v1/query', Schema\QueryTransactionStatusResponsePayload::class],
            ['QueryAccountBalance', new Schema\AccountBalanceQueryRequestPayload(), '/mpesa/accountbalance/v1/query', Schema\AccountBalanceQueryResponsePayload::class],
            ['RemitTax', new Schema\RemitKRARequestPayload(), '/mpesa/b2b/v1/remittax', Schema\RemitKRAResponsePayload::class],
            ['RegisterPullTransactions', new Schema\RegisterPullTransactionsRequestPayload(), '/pulltransactions/v1/register', Schema\RegisterPullTransactionsResponsePayload::class],
            ['QueryPullTransactions', new Schema\QueryPullTransactionsRequestPayload(), '/pulltransactions/v1/query', Schema\QueryPullTransactionsResponsePayload::class],
            ['BillManagerOptIn', new Schema\BillManagerOptInRequestPayload(), $bill . 'optin', Schema\BillManagerOptInResponsePayload::class],
            ['BillManagerUpdateOptInDetails', new Schema\BillManagerUpdateOptInDetailsRequestPayload(), $bill . 'change-optin-details', Schema\BillManagerResponsePayload::class],
            ['BillManagerSendSingleInvoice', new Schema\BillManagerSingleInvoiceRequestPayload(), $bill . 'single-invoicing', Schema\BillManagerResponsePayload::class],
            ['BillManagerSendBulkInvoice', [new Schema\BillManagerSingleInvoiceRequestPayload()], $bill . 'bulk-invoicing', Schema\BillManagerResponsePayload::class],
            ['BillManagerReconcilePayment', new Schema\BillManagerPaymentReconcilRequestPayload(), $bill . 'reconciliation', Schema\BillManagerResponsePayload::class],
            ['BillManagerCancelSingleInvoice', new Schema\BillManagerCancelInvoiceRequestPayload(), $bill . 'cancel-single-invoice', Schema\BillManagerResponsePayload::class],
            ['BillManagerBulkCancelInvoices', [new Schema\BillManagerCancelInvoiceRequestPayload()], $bill . 'cancel-bulk-invoices', Schema\BillManagerResponsePayload::class],
        ];
    }

    public function testAcknowledgePaymentUsesTheGivenUrl(): void
    {
        $transport = new FakeTransport();
        $this->Client($transport)->BillManagerAcknowledgePayment(new Schema\BillManagerReceiptAcknowledgementPayload(), 'https://sandbox.safaricom.co.ke/v1/ack');

        $this->assertSame('https://sandbox.safaricom.co.ke/v1/ack', $transport->Last()['url']);
    }

    public function testSwitchingEnvironmentDropsTheToken(): void
    {
        $transport = new FakeTransport();
        $client = $this->Client($transport);
        $client->Authorize();
        $client->SetProductionMode();

        $this->assertFalse($client->IsAuthorized());
        $client->RegisterURLs(new Schema\RegisterURLRequestPayload());
        $this->assertSame('https://api.safaricom.co.ke/mpesa/c2b/v2/registerurl', $transport->Last()['url']);
    }

    public function testThePasswordIsBuiltFromTheShortcodeAndPasskey(): void
    {
        $this->assertSame(base64_encode('174379passkey20231205153000'), $this->Client(new FakeTransport())->Password('20231205153000'));
        $this->assertMatchesRegularExpression('/^\d{14}$/', Daraja::Timestamp());
    }

    public function testResultDescriptions(): void
    {
        $this->assertSame('Invalid MSISDN', Daraja::GetResultDesc('C2B00011'));
        $this->assertSame('', Daraja::GetResultDesc('nope'));
    }
}
