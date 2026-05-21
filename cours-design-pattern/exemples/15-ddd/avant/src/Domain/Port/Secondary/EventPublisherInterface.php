<?php

namespace App\Domain\Port\Secondary;

interface EventPublisherInterface
{
    public function publish(object $event): void;
}
