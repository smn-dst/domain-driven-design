<?php

namespace App\Domain\Message;

use App\Domain\Entity\Commande;

final readonly class CommandePassee
{
    /**
     * @param LigneCommandePassee[] $lignes
     */
    public function __construct(
        public int $commandeId,
        public string $clientEmail,
        public float $total,
        public \DateTimeInterface $createdAt,
        public string $statut,
        public array $lignes,
    ) {}

    public static function fromCommande(Commande $commande): self
    {
        $lignes = [];
        foreach ($commande->getLignes() as $ligne) {
            $lignes[] = new LigneCommandePassee(
                produitNom: $ligne->getProduit()->getNom(),
                quantite: $ligne->getQuantite(),
                prixUnitaire: $ligne->getPrixUnitaire(),
            );
        }

        $commandeId = $commande->getId();
        if ($commandeId === null) {
            throw new \LogicException('La commande doit être persistée avant d\'émettre CommandePassee.');
        }

        return new self(
            commandeId: $commandeId,
            clientEmail: $commande->getClientEmail(),
            total: $commande->getTotal(),
            createdAt: $commande->getCreatedAt(),
            statut: $commande->getStatut(),
            lignes: $lignes,
        );
    }
}
