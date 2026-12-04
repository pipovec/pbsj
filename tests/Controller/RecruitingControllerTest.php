<?php declare(strict_types=1);

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;

final class RecruitingControllerTest extends WebTestCase
{
    public function testPlayersAreServerRendered(): void
    {
        $client = static::createClient();
        $payload = json_encode([
            'totalItems' => 1,
            'member' => [['nickname' => 'Hans', 'battles_all' => 9000, 'winrate' => '55.123', 'wn8' => '1800.2']],
        ], JSON_THROW_ON_ERROR);
        static::getContainer()->set('http_client', new MockHttpClient(new MockResponse($payload)));
        static::getContainer()->get('cache.app')->clear();

        $client->request('GET', '/rekrutierung');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('#recruiting .td-nickname', 'Hans');
        self::assertSelectorTextContains('#recruiting tbody', '55.12%');
    }
}
