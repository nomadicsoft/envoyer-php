<?php

namespace Nomadicsoft\Envoyer\Resources;

use Nomadicsoft\Envoyer\HttpClient;
use Nomadicsoft\Envoyer\Resources\Concerns\HasProject;

class Collaborators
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

        return $this->client->get("projects/{$projectId}/collaborators");
    }

    /**
     * @return array<string, mixed>
     */
    public function find(int|string $collaboratorId): array
    {
        $projectId = $this->requireProjectId();

        return $this->client->get("projects/{$projectId}/collaborators/{$collaboratorId}");
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function invite(array $payload): array
    {
        $projectId = $this->requireProjectId();

        return $this->client->post("projects/{$projectId}/collaborators", $payload);
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function remove(array $payload): array
    {
        $projectId = $this->requireProjectId();

        return $this->client->delete("projects/{$projectId}/collaborators", $payload);
    }
}
