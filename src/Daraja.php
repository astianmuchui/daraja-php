<?php

declare(strict_types=1);

namespace Daraja;

use DateTimeImmutable;
use DateTimeZone;
use Daraja\Http\Curl;
use Daraja\Http\Transport;
use Daraja\Schema\AccountBalanceQueryRequestPayload;
use Daraja\Schema\AccountBalanceQueryResponsePayload;
use Daraja\Schema\B2BEpressCheckoutRequestPayload;
use Daraja\Schema\B2BExpressCheckoutResponsePayload;
use Daraja\Schema\B2BPaymentRequestPayload;
use Daraja\Schema\B2BPaymentResponsePayload;
use Daraja\Schema\B2CAccountTopUpRequestPayload;
use Daraja\Schema\B2CPaymentRequestPayload;
use Daraja\Schema\B2CPaymentResponsePayload;
use Daraja\Schema\B2PochiPaymentRequestPayload;
use Daraja\Schema\BillManagerCancelInvoiceRequestPayload;
use Daraja\Schema\BillManagerOptInRequestPayload;
use Daraja\Schema\BillManagerOptInResponsePayload;
use Daraja\Schema\BillManagerPaymentReconcilRequestPayload;
use Daraja\Schema\BillManagerReceiptAcknowledgementPayload;
use Daraja\Schema\BillManagerResponsePayload;
use Daraja\Schema\BillManagerSingleInvoiceRequestPayload;
use Daraja\Schema\BillManagerUpdateOptInDetailsRequestPayload;
use Daraja\Schema\BusinessToBuyGoodsTransactionRequestPayload;
use Daraja\Schema\BusinessToPaybillTransactionRequestPayload;
use Daraja\Schema\DarajaAuthResponse;
use Daraja\Schema\GenericResponse;
use Daraja\Schema\LipaNaMpesaOnlinePaymentResponsePayload;
use Daraja\Schema\LipaNaMpesaOnlineRequestPayload;
use Daraja\Schema\OnlineTransactionQueryPayload;
use Daraja\Schema\OnlineTransactionQueryResponsePayload;
use Daraja\Schema\Payload;
use Daraja\Schema\QueryPullTransactionsRequestPayload;
use Daraja\Schema\QueryPullTransactionsResponsePayload;
use Daraja\Schema\QueryTransactionStatusRequestPayload;
use Daraja\Schema\QueryTransactionStatusResponsePayload;
use Daraja\Schema\RegisterPullTransactionsRequestPayload;
use Daraja\Schema\RegisterPullTransactionsResponsePayload;
use Daraja\Schema\RegisterURLRequestPayload;
use Daraja\Schema\RegisterURLResponsePayload;
use Daraja\Schema\RemitKRARequestPayload;
use Daraja\Schema\RemitKRAResponsePayload;
use Daraja\Schema\ReversalRequestPayload;
use Daraja\Schema\ReversalResponsePayload;
use Throwable;

class Daraja
{
    public string $AccessToken = '';
    public ?DateTimeImmutable $Expiry = null;

    public function __construct(
        public string $consumer_key = '',
        public string $consumer_secret = '',
        public string $shortcode = '',
        public string $passkey = '',
        public bool $production = false,
        private Transport $transport = new Curl(),
    ) {
    }

    public function Production(bool $state): void
    {
        if ($state !== $this->production)
        {
            $this->AccessToken = '';
            $this->Expiry = null;
        }

        $this->production = $state;
    }

    public function SetProductionMode(): void
    {
        $this->Production(true);
    }

    public function Url(string $path): string
    {
        return ($this->production ? Endpoints::PRODUCTION_URL : Endpoints::SANDBOX_URL) . $path;
    }

    public static function GetResultDesc(string $code): string
    {
        return ResultCode::Descriptions[$code] ?? '';
    }

    public static function Timestamp(): string
    {
        return (new DateTimeImmutable('now', new DateTimeZone('Africa/Nairobi')))->format('YmdHis');
    }

    public function Password(string $timestamp): string
    {
        return base64_encode($this->shortcode . $this->passkey . $timestamp);
    }

    public function IsAuthorized(): bool
    {
        return $this->AccessToken !== '' && $this->Expiry !== null && $this->Expiry > new DateTimeImmutable();
    }

    public function Authorize(): array
    {
        [$response, , $ok, $errs] = $this->Request('GET', $this->Url(Endpoints::AUTH), [
            'Authorization' => 'Basic ' . base64_encode($this->consumer_key . ':' . $this->consumer_secret),
        ], '', DarajaAuthResponse::class);

        if (!$ok)
        {
            return [false, $errs];
        }

        if ($response->access_token === '' || !ctype_digit($response->expires_in))
        {
            return [false, ['daraja: the authorization response has no usable token']];
        }

        $this->AccessToken = $response->access_token;
        $this->Expiry = (new DateTimeImmutable())->modify('+' . $response->expires_in . ' seconds');

        return [true, []];
    }

    public function LipaNaMpesaOnlinePayment(LipaNaMpesaOnlineRequestPayload $payload): array
    {
        return $this->Post(Endpoints::STK_PUSH, $payload, LipaNaMpesaOnlinePaymentResponsePayload::class);
    }

    public function QueryOnlineTransactionStatus(OnlineTransactionQueryPayload $payload): array
    {
        return $this->Post(Endpoints::STK_QUERY, $payload, OnlineTransactionQueryResponsePayload::class);
    }

    public function RegisterURLs(RegisterURLRequestPayload $payload): array
    {
        return $this->Post(Endpoints::REGISTER_URL, $payload, RegisterURLResponsePayload::class);
    }

    public function B2CPaymentRequest(B2CPaymentRequestPayload $payload): array
    {
        return $this->Post(Endpoints::B2C, $payload, B2CPaymentResponsePayload::class);
    }

    public function B2BPaymentRequest(B2BPaymentRequestPayload $payload): array
    {
        return $this->Post(Endpoints::B2B, $payload, B2BPaymentResponsePayload::class);
    }

    public function BusinessToPaybillTransaction(BusinessToPaybillTransactionRequestPayload $payload): array
    {
        return $this->Post(Endpoints::B2B, $payload, GenericResponse::class);
    }

    public function BusinessToBuyGoodsTransaction(BusinessToBuyGoodsTransactionRequestPayload $payload): array
    {
        return $this->Post(Endpoints::B2B, $payload, GenericResponse::class);
    }

    public function InitiateB2CAccountTopUp(B2CAccountTopUpRequestPayload $payload): array
    {
        return $this->Post(Endpoints::B2B, $payload, GenericResponse::class);
    }

    public function InitiateB2PochiPayment(B2PochiPaymentRequestPayload $payload): array
    {
        return $this->Post(Endpoints::B2POCHI, $payload, GenericResponse::class);
    }

    public function InitiateB2BExpressCheckout(B2BEpressCheckoutRequestPayload $payload): array
    {
        return $this->Post(Endpoints::B2B_EXPRESS, $payload, B2BExpressCheckoutResponsePayload::class);
    }

    public function ReverseTransaction(ReversalRequestPayload $payload): array
    {
        return $this->Post(Endpoints::REVERSAL, $payload, ReversalResponsePayload::class);
    }

    public function QueryTransactionStatus(QueryTransactionStatusRequestPayload $payload): array
    {
        return $this->Post(Endpoints::TRANSACTION_STATUS, $payload, QueryTransactionStatusResponsePayload::class);
    }

    public function QueryAccountBalance(AccountBalanceQueryRequestPayload $payload): array
    {
        return $this->Post(Endpoints::ACCOUNT_BALANCE, $payload, AccountBalanceQueryResponsePayload::class);
    }

    public function RemitTax(RemitKRARequestPayload $payload): array
    {
        return $this->Post(Endpoints::REMIT_TAX, $payload, RemitKRAResponsePayload::class);
    }

    public function RegisterPullTransactions(RegisterPullTransactionsRequestPayload $payload): array
    {
        return $this->Post(Endpoints::PULL_REGISTER, $payload, RegisterPullTransactionsResponsePayload::class);
    }

    public function QueryPullTransactions(QueryPullTransactionsRequestPayload $payload): array
    {
        return $this->Post(Endpoints::PULL_QUERY, $payload, QueryPullTransactionsResponsePayload::class);
    }

    public function BillManagerOptIn(BillManagerOptInRequestPayload $payload): array
    {
        return $this->Post(Endpoints::BILL_OPT_IN, $payload, BillManagerOptInResponsePayload::class);
    }

    public function BillManagerUpdateOptInDetails(BillManagerUpdateOptInDetailsRequestPayload $payload): array
    {
        return $this->Post(Endpoints::BILL_UPDATE_OPT_IN, $payload, BillManagerResponsePayload::class);
    }

    public function BillManagerSendSingleInvoice(BillManagerSingleInvoiceRequestPayload $payload): array
    {
        return $this->Post(Endpoints::BILL_SINGLE_INVOICE, $payload, BillManagerResponsePayload::class);
    }

    public function BillManagerSendBulkInvoice(array $payload): array
    {
        return $this->Post(Endpoints::BILL_BULK_INVOICE, $payload, BillManagerResponsePayload::class);
    }

    public function BillManagerReconcilePayment(BillManagerPaymentReconcilRequestPayload $payload): array
    {
        return $this->Post(Endpoints::BILL_RECONCILE, $payload, BillManagerResponsePayload::class);
    }

    public function BillManagerCancelSingleInvoice(BillManagerCancelInvoiceRequestPayload $payload): array
    {
        return $this->Post(Endpoints::BILL_CANCEL_SINGLE, $payload, BillManagerResponsePayload::class);
    }

    public function BillManagerBulkCancelInvoices(array $payload): array
    {
        return $this->Post(Endpoints::BILL_CANCEL_BULK, $payload, BillManagerResponsePayload::class);
    }

    public function BillManagerAcknowledgePayment(BillManagerReceiptAcknowledgementPayload $payload, string $url): array
    {
        return $this->Post($url, $payload, BillManagerResponsePayload::class);
    }

    private function Post(string $path, Payload|array $payload, string $out): array
    {
        if (!$this->IsAuthorized())
        {
            [$ok, $errs] = $this->Authorize();

            if (!$ok)
            {
                return [new $out(), 0, false, $errs];
            }
        }

        try
        {
            $body = json_encode($payload, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES);
        }
        catch (Throwable $e)
        {
            return [new $out(), 0, false, ['daraja: ' . $e->getMessage()]];
        }

        return $this->Request('POST', str_starts_with($path, 'https://') ? $path : $this->Url($path), [
            'Authorization' => 'Bearer ' . $this->AccessToken,
        ], $body, $out);
    }

    private function Request(string $method, string $url, array $headers, string $body, string $out): array
    {
        try
        {
            [$status, $text] = $this->transport->Send($method, $url, [...$headers, 'Content-Type' => 'application/json'], $body);
        }
        catch (Throwable $e)
        {
            return [new $out(), 0, false, [$e->getMessage()]];
        }

        if ($status < 200 || $status > 299)
        {
            return [new $out(), $status, false, ["daraja: $url responded $status: " . self::BodySnippet($text)]];
        }

        try
        {
            return [$out::From($text), $status, true, []];
        }
        catch (Throwable $e)
        {
            return [new $out(), $status, false, [$e->getMessage()]];
        }
    }

    private static function BodySnippet(string $body): string
    {
        $text = trim($body);

        return $text === '' ? '(empty body)' : substr($text, 0, 400);
    }
}
