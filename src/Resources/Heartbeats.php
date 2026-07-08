<?php

namespace Nomadicsoft\Envoyer\Resources;

use Nomadicsoft\Envoyer\HttpClient;
use Nomadicsoft\Envoyer\Resources\Concerns\HasProject;

class Heartbeats
{
    use HasProject;

    public function __construct(
        private readonly HttpClient $client,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function all(): array
    {
        $projectId = $this->requireProjectId();

        return $this->client->get("projects/{$projectId}/heartbeats");
    }

    /**
     * @return array<string, mixed>
     */
    public function find(int|string $heartbeatId): array
    {
        $projectId = $this->requireProjectId();

        return $this->client->get("projects/{$projectId}/heartbeats/{$heartbeatId}");
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function create(array $payload): array
    {
        $projectId = $this->requireProjectId();

        return $this->client->post("projects/{$projectId}/heartbeats", $payload);
    }

    /**
     * @return array<string, mixed>
     */
    public function delete(int|string $heartbeatId): array
    {
        $projectId = $this->requireProjectId();

        return $this->client->delete("projects/{$projectId}/heartbeats/{$heartbeatId}");
    }
}
