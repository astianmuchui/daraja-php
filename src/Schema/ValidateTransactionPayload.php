<?php

declare(strict_types=1);

namespace Daraja\Schema;

use Daraja\ResultCode;

class ValidateTransactionPayload extends Payload
{
    public function __construct(
        public string $TransactionType = '',
        public string $TransID = '',
        public string $TransTime = '',
        public string $TransAmount = '',
        public string $BusinessShortCode = '',
        public string $BillRefNumber = '',
        public string $InvoiceNumber = '',
        public string $OrgAccountBalance = '',
        public string $ThirdPartyTransID = '',
        public string $MSISDN = '',
        public string $FirstName = '',
        public string $MiddleName = '',
        public string $LastName = '',
    ) {
    }

    public function ToResponse(string $ResultCode = ResultCode::OtherError, bool $accept = false): ValidationResponse
    {
        return new ValidationResponse(
            ResultCode: $accept ? ResultCode::Accepted : $ResultCode,
            ResultDesc: $accept ? 'Accepted' : 'Rejected',
        );
    }
}
