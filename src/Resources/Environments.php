<?php

namespace Nomadicsoft\Envoyer\Resources;

use Nomadicsoft\Envoyer\HttpClient;
use Nomadicsoft\Envoyer\Resources\Concerns\HasProject;

class Environments
{
    use HasProject;

    public function __construct(
        private readonly HttpClient $client,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function get(string $environmentKey): array
    {
        $projectId = $this->requireProjectId();

        return $this->client->get("projects/{$projectId}/environment", [], [
            'key' => $environmentKey,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function servers(): array
    {
        $projectId = $this->requireProjectId();

        return $this->client->get("projects/{$projectId}/environment/servers");
    }

    /**
     * @param  list<int>  $serverIds
     * @return array<string, mixed>
     */
    public function update(string $environmentKey, string $contents, array $serverIds): array
    {
        $projectId = $this->requireProjectId();

        return $this->client->put("projects/{$projectId}/environment", [
            'key' => $environmentKey,
            'contents' => $contents,
            'servers' => array_values($serverIds),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function resetKey(string $newKey): array
    {
        $projectId = $this->requireProjectId();

        return $this->client->delete("projects/{$projectId}/environment", [
            'key' => $newKey,
        ]);
    }
}
