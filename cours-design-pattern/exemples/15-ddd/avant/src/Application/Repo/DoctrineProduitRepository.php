<?php

namespace App\Application\Repo;

use App\Domain\Entity\Produit;
use App\Domain\Port\Secondary\ProduitRepositoryInterface;
use Doctrine\ORM\EntityManagerInterface;

class DoctrineProduitRepository implements ProduitRepositoryInterface
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {}

    public function findAll(): array
    {
        return $this->em->getRepository(Produit::class)->findAll();
    }

    public function findByIds(array $ids): array
    {
        if ($ids === []) {
            return [];
        }

        $produits = $this->em->getRepository(Produit::class)->findBy(['id' => array_map('intval', $ids)]);
        $indexed = [];
        foreach ($produits as $produit) {
            $indexed[$produit->getId()] = $produit;
        }

        return $indexed;
    }

    public function save(Produit $produit): void
    {
        $this->em->persist($produit);
        $this->em->flush();
    }
}
