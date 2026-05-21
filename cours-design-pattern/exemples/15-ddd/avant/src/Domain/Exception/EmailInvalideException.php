<?php

namespace App\Domain\Exception;

class EmailInvalideException extends \DomainException
{
    public function __construct(string $email)
    {
        parent::__construct('Email invalide.');
        $this->message = sprintf('Email invalide : "%s".', $email);
    }
}
