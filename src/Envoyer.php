<?php

namespace Nomadicsoft\Envoyer;

use Nomadicsoft\Envoyer\Resources\Actions;
use Nomadicsoft\Envoyer\Resources\Collaborators;
use Nomadicsoft\Envoyer\Resources\Deployments;
use Nomadicsoft\Envoyer\Resources\Environments;
use Nomadicsoft\Envoyer\Resources\Heartbeats;
use Nomadicsoft\Envoyer\Resources\Hooks;
use Nomadicsoft\Envoyer\Resources\Notifications;
use Nomadicsoft\Envoyer\Resources\Projects;
use Nomadicsoft\Envoyer\Resources\Servers;

class Envoyer
{
    public function __construct(
        private readonly HttpClient $client,
    ) {}

    public static function make(string $token, ?string $baseUrl = null): self
    {
        return new self(new HttpClient($token, $baseUrl ?? 'https://envoyer.io/api'));
    }

    public function projects(): Projects
    {
        return new Projects($this->client);
    }

    public function servers(): Servers
    {
        return new Servers($this->client);
    }

    public function environments(): Environments
    {
        return new Environments($this->client);
    }

    public function deployments(): Deployments
    {
        return new Deployments($this->client);
    }

    public function hooks(): Hooks
    {
        return new Hooks($this->client);
    }

    public function heartbeats(): Heartbeats
    {
        return new Heartbeats($this->client);
    }

    public function collaborators(): Collaborators
    {
        return new Collaborators($this->client);
    }

    public function notifications(): Notifications
    {
        return new Notifications($this->client);
    }

    public function actions(): Actions
    {
        return new Actions($this->client);
    }
}
