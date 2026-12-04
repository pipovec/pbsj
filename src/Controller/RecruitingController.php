<?php declare(strict_types=1);

namespace App\Controller;

use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\Cache\ItemInterface;
use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\HttpClient\Exception\ExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

final class RecruitingController extends AbstractController
{
    public function __construct(
        private readonly HttpClientInterface $httpClient,
        private readonly CacheInterface $cache,
        private readonly LoggerInterface $logger,
    ) {
    }

    #[Route('/rekrutierung', name: 'app_recruiting')]
    public function index(): Response
    {
        // Same default query as the Vue store, so the server-rendered table matches the first client render.
        $data = $this->cache->get('recruiting-initial', function (ItemInterface $item): array {
            $item->expiresAfter(600);

            try {
                $response = $this->httpClient->request('GET', 'https://api2.fpcstat.cz/api/recruiting-germany', [
                    'headers' => ['accept' => 'application/ld+json'],
                    'query' => [
                        'page' => 1,
                        'itemsPerPage' => 10,
                        'order[wn8]' => 'desc',
                        'wn8[gt]' => 1500,
                    ],
                ]);

                return $response->toArray();
            } catch (ExceptionInterface $e) {
                $this->logger->warning('Unable to load recruiting players', ['exception' => $e]);
                $item->expiresAfter(30);

                return [];
            }
        });

        return $this->render('recruiting/index.html.twig', ['playersData' => $data]);
    }
}
