<?php

declare(strict_types=1);

namespace Daraja;

use InvalidArgumentException;
use OpenSSLAsymmetricKey;
use RuntimeException;

final class Security
{
    public static function GenerateSecurityCredential(string $initiatorPassword, string $cert): string
    {
        if ($initiatorPassword === '')
        {
            throw new InvalidArgumentException('daraja: initiator password is empty');
        }

        if (!openssl_public_encrypt($initiatorPassword, $encrypted, self::PublicKey($cert), OPENSSL_PKCS1_PADDING))
        {
            throw new RuntimeException('daraja: the password could not be encrypted');
        }

        return base64_encode($encrypted);
    }

    public static function GenerateSecurityCredentialFromFile(string $initiatorPassword, string $certPath): string
    {
        $cert = is_file($certPath) ? file_get_contents($certPath) : false;

        if ($cert === false)
        {
            throw new RuntimeException("daraja: cannot read the certificate at $certPath");
        }

        return self::GenerateSecurityCredential($initiatorPassword, $cert);
    }

    private static function PublicKey(string $cert): OpenSSLAsymmetricKey
    {
        if (!str_contains($cert, '-----BEGIN'))
        {
            $cert = "-----BEGIN CERTIFICATE-----\n" . chunk_split(base64_encode($cert), 64, "\n") . "-----END CERTIFICATE-----\n";
        }

        $key = @openssl_pkey_get_public($cert);

        if ($key === false || openssl_pkey_get_details($key)['type'] !== OPENSSL_KEYTYPE_RSA)
        {
            throw new InvalidArgumentException('daraja: certificate does not contain an RSA public key');
        }

        return $key;
    }
}
