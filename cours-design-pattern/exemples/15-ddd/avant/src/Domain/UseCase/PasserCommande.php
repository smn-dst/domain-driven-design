<?php

namespace App\Domain\UseCase;

use App\Domain\Entity\Commande;
use App\Domain\Entity\Email;
use App\Domain\Port\Secondary\CommandeRepositoryInterface;
use App\Domain\Port\Secondary\EventPublisherInterface;
use App\Domain\Port\Secondary\ProduitRepositoryInterface;

/**
 * Port primaire — Use case « Passer une commande ».
 */
class PasserCommande
{
    public function __construct(
        private ProduitRepositoryInterface $produitRepository,
        private CommandeRepositoryInterface $commandeRepository,
        private EventPublisherInterface $eventPublisher,
    ) {}

    /**
     * @param array<int|string, int|string> $items [produitId => quantite]
     *
     * @return array{commandeId: int, clientEmail: string}
     */
    public function execute(string $email, array $items): array
    {
        $emailVo = new Email($email);

        $produitIds = [];
        foreach ($items as $produitId => $quantite) {
            if ((int) $quantite > 0) {
                $produitIds[] = (int) $produitId;
            }
        }

        $produitsById = $this->produitRepository->findByIds($produitIds);

        $commande = Commande::passer($emailVo, $produitsById, $items);

        $this->commandeRepository->save($commande);

        foreach ($commande->pullDomainEvents() as $event) {
            $this->eventPublisher->publish($event);
        }

        return [
            'commandeId' => $commande->getId(),
            'clientEmail' => $commande->getClientEmail(),
        ];
    }
}
