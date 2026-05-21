<?php

namespace App\Domain\Port\Secondary;

use App\Domain\Entity\Produit;

interface ProduitRepositoryInterface
{
    /**
     * @return Produit[]
     */
    public function findAll(): array;

    /**
     * @param int[] $ids
     * @return array<int, Produit> indexé par id
     */
    public function findByIds(array $ids): array;

    public function save(Produit $produit): void;
}
