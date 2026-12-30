<?php

declare(strict_types=1);

namespace Daraja;

final class Endpoints
{
    public const PRODUCTION_URL = 'https://api.safaricom.co.ke';
    public const SANDBOX_URL = 'https://sandbox.safaricom.co.ke';

    public const AUTH = '/oauth/v1/generate?grant_type=client_credentials';
    public const REGISTER_URL = '/mpesa/c2b/v2/registerurl';
    public const ACCOUNT_BALANCE = '/mpesa/accountbalance/v1/query';
    public const STK_PUSH = '/mpesa/stkpush/v1/processrequest';
    public const STK_QUERY = '/mpesa/stkpushquery/v1/query';
    public const REVERSAL = '/mpesa/reversal/v1/request';
    public const B2B = '/mpesa/b2b/v1/paymentrequest';
    public const B2C = '/mpesa/b2c/v1/paymentrequest';
    public const TRANSACTION_STATUS = '/mpesa/transactionstatus/v1/query';
    public const PULL_REGISTER = '/pulltransactions/v1/register';
    public const PULL_QUERY = '/pulltransactions/v1/query';
    public const REMIT_TAX = '/mpesa/b2b/v1/remittax';
    public const B2B_EXPRESS = '/v1/ussdpush/get-msisdn';
    public const B2POCHI = '/mpesa/b2pochi/v1/paymentrequest';
    public const BILL_OPT_IN = '/v1/billmanager-invoice/optin';
    public const BILL_UPDATE_OPT_IN = '/v1/billmanager-invoice/change-optin-details';
    public const BILL_SINGLE_INVOICE = '/v1/billmanager-invoice/single-invoicing';
    public const BILL_BULK_INVOICE = '/v1/billmanager-invoice/bulk-invoicing';
    public const BILL_RECONCILE = '/v1/billmanager-invoice/reconciliation';
    public const BILL_CANCEL_SINGLE = '/v1/billmanager-invoice/cancel-single-invoice';
    public const BILL_CANCEL_BULK = '/v1/billmanager-invoice/cancel-bulk-invoices';
}
