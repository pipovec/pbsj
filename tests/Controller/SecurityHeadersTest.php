<?php declare(strict_types=1);

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class SecurityHeadersTest extends WebTestCase
{
    public function testHeadersAreSet(): void
    {
        $client = static::createClient();
        $client->request('GET', '/robots.txt', server: ['HTTPS' => 'on']);

        self::assertResponseHeaderSame('X-Frame-Options', 'SAMEORIGIN');
        self::assertResponseHeaderSame('Cross-Origin-Opener-Policy', 'same-origin');
        self::assertResponseHasHeader('Strict-Transport-Security');
        self::assertStringContainsString("frame-ancestors 'self'", $client->getResponse()->headers->get('Content-Security-Policy'));
    }
}
