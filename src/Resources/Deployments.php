<?php

namespace Nomadicsoft\Envoyer\Resources;

use Nomadicsoft\Envoyer\HttpClient;
use Nomadicsoft\Envoyer\Resources\Concerns\HasProject;

class Deployments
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

        return $this->client->get("projects/{$projectId}/deployments");
    }

    /**
     * @return array<string, mixed>
     */
    public function find(int|string $deploymentId): array
    {
        $projectId = $this->requireProjectId();

        return $this->client->get("projects/{$projectId}/deployments/{$deploymentId}");
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function deploy(array $payload = []): array
    {
        $projectId = $this->requireProjectId();

        return $this->client->post("projects/{$projectId}/deployments", $payload);
    }

    /**
     * @return array<string, mixed>
     */
    public function cancel(int|string $deploymentId): array
    {
        $projectId = $this->requireProjectId();

        return $this->client->delete("projects/{$projectId}/deployments/{$deploymentId}");
    }
}
