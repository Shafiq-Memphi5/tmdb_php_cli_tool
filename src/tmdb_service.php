<?php

namespace Tmdb;
require_once realpath(__DIR__ . "/../vendor/autoload.php");
use GuzzleHttp\Client;
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(dirname(__DIR__));
$dotenv->safeLoad();

class Tmdb
{
    private Client $client;
    private string $apiKey;
    private string $endpoint;
    public function __construct(
    ) {
        $this->client = new Client(["verify" => false]);
        $this->apiKey = $_ENV["API_KEY"];
        $this->endpoint = $_ENV['URL_ENDPOINT'];
    }
    public function getMovies(string $type): array
    {
        $path = $this->endpoint . $type;
        /*
        $path = match ($type) {
            'playing' => $this->endpoint . 'now_playing',
            'popular' => $this->endpoint . 'popular',
            'top' => $this->endpoint . 'top_rated',
            'upcoming' => $this->endpoint . 'upcoming',
        };
        */
        $response = $this->client->request('GET', $path, [
            'query' => [
                'api_key' => $this->apiKey,
            ]
        ]);
        //$body = $response->getBody()->getContents();
        //echo $body;
        
        $result = json_decode($response->getBody()->getContents(), true);
        //var_dump($result);
        return $result['results'];
    }
}