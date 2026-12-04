<?php declare(strict_types=1);

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;

final class DeparturesControllerTest extends WebTestCase
{
    public function testPlayersAreServerRendered(): void
    {
        $client = static::createClient();
        $payload = json_encode([
            'totalItems' => 1,
            'member' => [['nickname' => 'Hans', 'abbreviation' => 'ABC', 'battles' => 5000, 'wn8' => 1500.4]],
        ], JSON_THROW_ON_ERROR);
        static::getContainer()->set('http_client', new MockHttpClient(new MockResponse($payload)));
        static::getContainer()->get('cache.app')->clear();

        $crawler = $client->request('GET', '/abgänge-von-spielern?clear_cache=1');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('#departures .dep-nickname', 'Hans');
        self::assertSelectorTextContains('#departures .dep-card-stats', '1500');
        self::assertCount(1, $crawler->filter('meta[name=description]'));
        self::assertCount(1, $crawler->filter('link[rel=canonical]'));
    }
}
