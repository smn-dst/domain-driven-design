<?php

namespace App\Application\Repo;

use App\Domain\Entity\Commande;
use App\Domain\Port\Secondary\CommandeRepositoryInterface;
use Doctrine\ORM\EntityManagerInterface;

class DoctrineCommandeRepository implements CommandeRepositoryInterface
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {}

    public function save(Commande $commande): void
    {
        $this->em->persist($commande);
        foreach ($commande->getLignes() as $ligne) {
            $this->em->persist($ligne);
        }
        $this->em->flush();
    }

    public function find(int $id): ?Commande
    {
        return $this->em->getRepository(Commande::class)->find($id);
    }

    public function findByClientEmail(string $email): array
    {
        return $this->em->getRepository(Commande::class)->findBy(
            ['clientEmail' => $email],
            ['createdAt' => 'DESC'],
        );
    }
}
