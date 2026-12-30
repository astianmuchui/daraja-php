<?php

declare(strict_types=1);

namespace Daraja\Tests;

use Daraja\ResultCode;
use Daraja\Schema\BillManagerSingleInvoiceRequestPayload;
use Daraja\Schema\C2BConfirmationRequestPayload;
use Daraja\Schema\CallbackPayload;
use Daraja\Schema\InvoiceItem;
use Daraja\Schema\QueryPullTransactionsResponsePayload;
use Daraja\Schema\ValidateTransactionPayload;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class SchemaTest extends TestCase
{
    public function testItReadsAConfirmation(): void
    {
        $payload = C2BConfirmationRequestPayload::From('{"TransactionType":"Pay Bill","TransID":"RKTQDM7W6S","TransTime":"20191122063845","TransAmount":10,"BusinessShortCode":600638,"BillRefNumber":"0712345678","MSISDN":"2547*****126","FirstName":"John","LastName":null,"Extra":"x"}');

        $this->assertSame('RKTQDM7W6S', $payload->TransID);
        $this->assertSame('10', $payload->TransAmount);
        $this->assertSame('600638', $payload->BusinessShortCode);
        $this->assertSame('John', $payload->FirstName);
        $this->assertSame('', $payload->LastName);
    }

    public function testValidationResponses(): void
    {
        $payload = new ValidateTransactionPayload();

        $this->assertSame(['ResultCode' => '0', 'ResultDesc' => 'Accepted'], $payload->ToResponse(accept: true)->ToArray());
        $this->assertSame(['ResultCode' => 'C2B00012', 'ResultDesc' => 'Rejected'], $payload->ToResponse(ResultCode::InvalidAccount, false)->ToArray());
    }

    #[DataProvider('ParameterShapes')]
    public function testResultParametersComeAsOneOrMany(string $parameters): void
    {
        $payload = CallbackPayload::From('{"Result":{"ResultType":0,"ResultCode":0,"ResultDesc":"ok","ResultParameters":{"ResultParameter":' . $parameters . '},"ReferenceData":{"ReferenceItem":{"Key":"Url","Value":"https://example.com"}}}}');

        $this->assertSame('0', $payload->Result->ResultCode);
        $this->assertSame('190.00', $payload->Result->ResultParameters->ResultParameter->Get('Amount'));
        $this->assertSame('', $payload->Result->ResultParameters->ResultParameter->Get('Missing'));
        $this->assertSame('https://example.com', $payload->Result->ReferenceData->ReferenceItem->Get('Url'));
    }

    public static function ParameterShapes(): array
    {
        return [
            'one' => ['{"Key":"Amount","Value":"190.00"}'],
            'many' => ['[{"Key":"Other","Value":1},{"Key":"Amount","Value":"190.00"}]'],
        ];
    }

    #[DataProvider('PulledLists')]
    public function testPulledTransactions(string $response, int $count): void
    {
        $payload = QueryPullTransactionsResponsePayload::From('{"ResponseCode":1000,"Response":' . $response . '}');

        $this->assertSame('1000', $payload->ResponseCode);
        $this->assertCount($count, $payload->Response);

        foreach ($payload->Response as $transaction)
        {
            $this->assertSame('A1', $transaction->transactionId);
            $this->assertSame('10', $transaction->amount);
        }
    }

    public static function PulledLists(): array
    {
        $row = '{"transactionId":"A1","msisdn":70000000,"amount":10}';

        return [
            'nested' => ["[[$row]]", 1],
            'pages' => ["[[$row],[$row]]", 2],
            'flat' => ["[$row]", 1],
            'null' => ['null', 0],
            'empty' => ['[]', 0],
            'nested empty' => ['[[]]', 0],
        ];
    }

    #[DataProvider('Garbage')]
    public function testItRejectsGarbage(string $body): void
    {
        $this->expectException(InvalidArgumentException::class);
        QueryPullTransactionsResponsePayload::From($body);
    }

    public static function Garbage(): array
    {
        return [['not json'], ['"text"'], ['{"Response":"not a list"}']];
    }

    public function testRequestsKeepSafaricomKeys(): void
    {
        $invoice = new BillManagerSingleInvoiceRequestPayload(billedFullName: 'Jane Doe', invoiceItems: [new InvoiceItem(itemName: 'Rent', amount: '10000')]);

        $this->assertSame('Jane Doe', $invoice->ToArray()['billedFullName']);
        $this->assertSame([['itemName' => 'Rent', 'amount' => '10000']], $invoice->ToArray()['invoiceItems']);
    }
}
