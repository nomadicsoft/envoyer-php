<?php

namespace Nomadicsoft\Envoyer\Resources;

use Nomadicsoft\Envoyer\HttpClient;
use Nomadicsoft\Envoyer\Resources\Concerns\HasProject;

class Hooks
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

        return $this->client->get("projects/{$projectId}/hooks");
    }

    /**
     * @return array<string, mixed>
     */
    public function find(int|string $hookId): array
    {
        $projectId = $this->requireProjectId();

        return $this->client->get("projects/{$projectId}/hooks/{$hookId}");
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function create(array $payload): array
    {
        $projectId = $this->requireProjectId();

        return $this->client->post("projects/{$projectId}/hooks", $payload);
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function update(int|string $hookId, array $payload): array
    {
        $projectId = $this->requireProjectId();

        return $this->client->put("projects/{$projectId}/hooks/{$hookId}", $payload);
    }

    /**
     * @return array<string, mixed>
     */
    public function delete(int|string $hookId): array
    {
        $projectId = $this->requireProjectId();

        return $this->client->delete("projects/{$projectId}/hooks/{$hookId}");
    }
}
