<?php

namespace Nomadicsoft\Envoyer;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Nomadicsoft\Envoyer\Exceptions\EnvoyerException;

class HttpClient
{
    public function __construct(
        private readonly string $token,
        private readonly string $baseUrl = 'https://envoyer.io/api',
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function get(string $uri, array $query = [], array $body = []): array
    {
        $request = $this->request();

        if ($body !== []) {
            return $this->decode($request->withBody(json_encode($body), 'application/json')->get($this->path($uri), $query));
        }

        return $this->decode($request->get($this->path($uri), $query));
    }

    /**
     * @return array<string, mixed>
     */
    public function post(string $uri, array $payload = []): array
    {
        return $this->decode($this->request()->post($this->path($uri), $payload));
    }

    /**
     * @return array<string, mixed>
     */
    public function put(string $uri, array $payload = []): array
    {
        return $this->decode($this->request()->put($this->path($uri), $payload));
    }

    /**
     * @return array<string, mixed>
     */
    public function delete(string $uri, array $payload = []): array
    {
        $request = $this->request();

        if ($payload === []) {
            return $this->decode($request->delete($this->path($uri)));
        }

        return $this->decode($request->withBody(json_encode($payload), 'application/json')->delete($this->path($uri)));
    }

    private function request(): PendingRequest
    {
        return Http::withToken($this->token)
            ->acceptJson()
            ->asJson()
            ->baseUrl(rtrim($this->baseUrl, '/'));
    }

    private function path(string $uri): string
    {
        return '/'.ltrim($uri, '/');
    }

    /**
     * @return array<string, mixed>
     */
    private function decode(Response $response): array
    {
        if ($response->successful()) {
            $json = $response->json();

            return is_array($json) ? $json : [];
        }

        $body = $response->json();
        $message = is_array($body) && isset($body['message'])
            ? (string) $body['message']
            : $response->body();

        if ($message === '') {
            $message = 'Envoyer API request failed.';
        }

        throw new EnvoyerException(
            $message,
            $response->status(),
            is_array($body) ? $body : null,
        );
    }
}
