<?php

declare(strict_types=1);

namespace Daraja\Tests;

use Daraja\Security;
use InvalidArgumentException;
use OpenSSLAsymmetricKey;
use PHPUnit\Framework\TestCase;
use RuntimeException;

final class SecurityTest extends TestCase
{
    private static OpenSSLAsymmetricKey $key;
    private static string $pem = '';

    public static function setUpBeforeClass(): void
    {
        self::$key = openssl_pkey_new(['private_key_bits' => 2048, 'private_key_type' => OPENSSL_KEYTYPE_RSA]);
        $request = openssl_csr_new(['commonName' => 'test.safaricom.co.ke'], self::$key);
        openssl_x509_export(openssl_csr_sign($request, null, self::$key, 1), self::$pem);
    }

    private static function Der(): string
    {
        return base64_decode(preg_replace('/-----[^-]+-----|\s/', '', self::$pem));
    }

    public function testItEncryptsWithEveryCertificateFormat(): void
    {
        foreach ([self::$pem, self::Der(), openssl_pkey_get_details(self::$key)['key']] as $cert)
        {
            openssl_private_decrypt(base64_decode(Security::GenerateSecurityCredential('s3cret', $cert)), $plain, self::$key);
            $this->assertSame('s3cret', $plain);
        }
    }

    public function testTheCredentialIsRandomised(): void
    {
        $this->assertNotSame(Security::GenerateSecurityCredential('s3cret', self::$pem), Security::GenerateSecurityCredential('s3cret', self::$pem));
    }

    public function testItReadsTheCertificateFromAFile(): void
    {
        $path = tempnam(sys_get_temp_dir(), 'cert');
        file_put_contents($path, self::$pem);

        try
        {
            $this->assertNotSame('', Security::GenerateSecurityCredentialFromFile('s3cret', $path));
        }
        finally
        {
            unlink($path);
        }

        $this->expectException(RuntimeException::class);
        Security::GenerateSecurityCredentialFromFile('s3cret', $path);
    }

    public function testItRejectsAnEmptyPassword(): void
    {
        $this->expectException(InvalidArgumentException::class);
        Security::GenerateSecurityCredential('', self::$pem);
    }

    public function testItRejectsABadCertificate(): void
    {
        $this->expectException(InvalidArgumentException::class);
        Security::GenerateSecurityCredential('s3cret', 'not a certificate');
    }
}
