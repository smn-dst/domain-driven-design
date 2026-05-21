<?php

namespace App\Domain\Message;

final readonly class LigneCommandePassee
{
    public function __construct(
        public string $produitNom,
        public int $quantite,
        public float $prixUnitaire,
    ) {}
}
