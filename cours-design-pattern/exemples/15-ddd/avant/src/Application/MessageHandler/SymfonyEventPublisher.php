<?php

namespace App\Application\MessageHandler;

use App\Domain\Port\Secondary\EventPublisherInterface;
use Symfony\Component\Messenger\MessageBusInterface;

class SymfonyEventPublisher implements EventPublisherInterface
{
    public function __construct(
        private MessageBusInterface $bus,
    ) {}

    public function publish(object $event): void
    {
        $this->bus->dispatch($event);
    }
}
