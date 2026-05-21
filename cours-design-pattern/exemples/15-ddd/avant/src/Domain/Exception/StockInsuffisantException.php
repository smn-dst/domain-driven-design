<?php

namespace App\Domain\Exception;

class StockInsuffisantException extends \DomainException
{
    public function __construct(
        public readonly string $produitNom,
        public readonly int $stockDisponible,
    ) {
        parent::__construct(
            sprintf(
                'Stock insuffisant pour « %s » (stock : %d).',
                $produitNom,
                $stockDisponible,
            ),
        );
    }
}
