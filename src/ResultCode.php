<?php

declare(strict_types=1);

namespace Daraja;

final class ResultCode
{
    public const Accepted = '0';
    public const InvalidMSISDN = 'C2B00011';
    public const InvalidAccount = 'C2B00012';
    public const InvalidAmount = 'C2B00013';
    public const InvalidKYC = 'C2B00014';
    public const InvalidShortcode = 'C2B00015';
    public const OtherError = 'C2B00016';

    public const Descriptions = [
        self::Accepted => 'Accepted',
        self::InvalidMSISDN => 'Invalid MSISDN',
        self::InvalidAccount => 'Invalid Account Number',
        self::InvalidAmount => 'Invalid Amount',
        self::InvalidKYC => 'Invalid KYC Details',
        self::InvalidShortcode => 'Invalid Shortcode',
        self::OtherError => 'Other Error',
    ];
}
