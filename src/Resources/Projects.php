<?php

namespace Nomadicsoft\Envoyer\Resources;

use Nomadicsoft\Envoyer\HttpClient;

class Projects
{
    public function __construct(
        private readonly HttpClient $client,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function all(): array
    {
        return $this->client->get('projects');
    }

    /**
     * @return array<string, mixed>
     */
    public function find(int|string $projectId): array
    {
        return $this->client->get("projects/{$projectId}");
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function create(array $payload): array
    {
        return $this->client->post('projects', $payload);
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function update(int|string $projectId, array $payload): array
    {
        return $this->client->put("projects/{$projectId}", $payload);
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function updateSource(int|string $projectId, array $payload): array
    {
        return $this->client->put("projects/{$projectId}/source", $payload);
    }

    /**
     * @return array<string, mixed>
     */
    public function delete(int|string $projectId): array
    {
        return $this->client->delete("projects/{$projectId}");
    }

    /**
     * @return array<string, mixed>
     */
    public function listFolders(int|string $projectId): array
    {
        return $this->client->get("projects/{$projectId}/folders");
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function createFolder(int|string $projectId, array $payload): array
    {
        return $this->client->post("projects/{$projectId}/folders", $payload);
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function deleteFolder(int|string $projectId, array $payload): array
    {
        return $this->client->delete("projects/{$projectId}/folders", $payload);
    }
}
