<?php

namespace App\Domain\Port\Secondary;

use App\Domain\Entity\Commande;

interface CommandeRepositoryInterface
{
    public function save(Commande $commande): void;

    public function find(int $id): ?Commande;

    /**
     * @return Commande[]
     */
    public function findByClientEmail(string $email): array;
}
