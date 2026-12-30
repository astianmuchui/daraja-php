<?php

declare(strict_types=1);

namespace Daraja\Schema;

class BillManagerOptInRequestPayload extends Payload
{
    public function __construct(
        public string $shortcode = '',
        public string $email = '',
        public string $officialContact = '',
        public string $sendReminders = '',
        public string $logo = '',
        public string $callbackurl = '',
    ) {
    }
}
