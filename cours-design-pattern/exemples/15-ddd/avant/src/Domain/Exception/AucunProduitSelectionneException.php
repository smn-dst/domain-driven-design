<?php

namespace App\Domain\Exception;

class AucunProduitSelectionneException extends \DomainException
{
    public function __construct()
    {
        parent::__construct('Vous devez sélectionner au moins un produit.');
    }
}
