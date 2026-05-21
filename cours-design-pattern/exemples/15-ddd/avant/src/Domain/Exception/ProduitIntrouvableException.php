<?php

namespace App\Domain\Exception;

class ProduitIntrouvableException extends \DomainException
{
    public function __construct(int $produitId)
    {
        parent::__construct(sprintf('Produit #%d introuvable.', $produitId));
    }
}
