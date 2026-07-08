<?php

namespace Nomadicsoft\Envoyer\Resources;

use Nomadicsoft\Envoyer\HttpClient;
use Nomadicsoft\Envoyer\Resources\Concerns\HasProject;

class Servers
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

        return $this->client->get("projects/{$projectId}/servers");
    }

    /**
     * @return array<string, mixed>
     */
    public function find(int|string $serverId): array
    {
        $projectId = $this->requireProjectId();

        return $this->client->get("projects/{$projectId}/servers/{$serverId}");
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function create(array $payload): array
    {
        $projectId = $this->requireProjectId();

        return $this->client->post("projects/{$projectId}/servers", $payload);
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function update(int|string $serverId, array $payload): array
    {
        $projectId = $this->requireProjectId();

        return $this->client->put("projects/{$projectId}/servers/{$serverId}", $payload);
    }

    /**
     * @return array<string, mixed>
     */
    public function delete(int|string $serverId): array
    {
        $projectId = $this->requireProjectId();

        return $this->client->delete("projects/{$projectId}/servers/{$serverId}");
    }

    /**
     * @return array<string, mixed>
     */
    public function refresh(int|string $serverId): array
    {
        $projectId = $this->requireProjectId();

        return $this->client->post("projects/{$projectId}/servers/{$serverId}/refresh");
    }
}
