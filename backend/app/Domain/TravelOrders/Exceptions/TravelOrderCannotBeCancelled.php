<?php

namespace App\Domain\TravelOrders\Exceptions;

use DomainException;

class TravelOrderCannotBeCancelled extends DomainException
{
    public function __construct(
        string $message = 'Não é possível cancelar um pedido de viagem aprovado.'
    ) {
        parent::__construct($message);
    }
}
