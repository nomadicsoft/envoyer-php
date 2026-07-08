<?php

namespace Nomadicsoft\Envoyer\Resources\Concerns;

trait HasProject
{
    protected ?int $projectId = null;

    public function on(int|string $projectId): static
    {
        $clone = clone $this;
        $clone->projectId = (int) $projectId;

        return $clone;
    }

    protected function requireProjectId(): int
    {
        if ($this->projectId === null) {
            throw new \InvalidArgumentException('Project ID is required. Call on($projectId) first.');
        }

        return $this->projectId;
    }
}
