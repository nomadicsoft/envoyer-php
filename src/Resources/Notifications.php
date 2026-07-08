<?php

namespace Nomadicsoft\Envoyer\Resources;

use Nomadicsoft\Envoyer\HttpClient;
use Nomadicsoft\Envoyer\Resources\Concerns\HasProject;

class Notifications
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

        return $this->client->get("projects/{$projectId}/notifications");
    }

    /**
     * @return array<string, mixed>
     */
    public function find(int|string $notificationId): array
    {
        $projectId = $this->requireProjectId();

        return $this->client->get("projects/{$projectId}/notifications/{$notificationId}");
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function create(array $payload): array
    {
        $projectId = $this->requireProjectId();

        return $this->client->post("projects/{$projectId}/notifications", $payload);
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function update(int|string $notificationId, array $payload): array
    {
        $projectId = $this->requireProjectId();

        return $this->client->put("projects/{$projectId}/notifications/{$notificationId}", $payload);
    }

    /**
     * @return array<string, mixed>
     */
    public function delete(int|string $notificationId): array
    {
        $projectId = $this->requireProjectId();

        return $this->client->delete("projects/{$projectId}/notifications/{$notificationId}");
    }
}
