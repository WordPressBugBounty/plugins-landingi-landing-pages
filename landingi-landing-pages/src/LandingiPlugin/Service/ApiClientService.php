<?php
namespace Landingi\Wordpress\Plugin\LandingiPlugin\Service;

use Landingi\Wordpress\Vendor\GuzzleHttp\Client;
use Landingi\Wordpress\Vendor\GuzzleHttp\Exception\ClientException;
use Landingi\Wordpress\Vendor\GuzzleHttp\Exception\ServerException;
use Landingi\Wordpress\Plugin\LandingiPlugin\Service\ApiClient\InvalidTokenException;
use Landingi\Wordpress\Plugin\LandingiPlugin\Service\ApiClient\LandingiApiErrorException;
use Landingi\Wordpress\Vendor\Psr\Http\Message\ResponseInterface;

class ApiClientService
{
    private Client $guzzle;
    private string $landingListPath = 'wordpress/landings';

    public function __construct($url, $apiToken)
    {
        $this->guzzle = $this->createClient($url, $apiToken);
    }

    /**
     * @return mixed
     * @throws LandingiApiErrorException
     * @throws InvalidTokenException
     * @throws \JsonException
     */
    public function getLandingsForAccount(int $page = 1, ?string $searchPhrase = ''): mixed
    {
        try {
            $request = $this->get($this->landingListPath, [
                'page' => $page,
                'searchPhrase' => $searchPhrase,
                'include_static' => 'true',
            ]);
        } catch (ClientException $exception) {
            throw new InvalidTokenException();
        } catch (ServerException $exception) {
            throw new LandingiApiErrorException();
        }

        return json_decode($request->getBody()->getContents(), true, 512, JSON_THROW_ON_ERROR);
    }

    private function createClient($url, $apiToken): Client
    {
        return new Client([
            'base_uri' => $url,
            'headers' => [
                'apiKey' => $apiToken
            ],
            'verify' => false,
        ]);
    }

    private function get($path, $params): ResponseInterface
    {
        return $this->guzzle->get($path, [
            'query' => $params
        ]);
    }
}
