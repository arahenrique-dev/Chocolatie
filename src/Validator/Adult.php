<?php

namespace App\Validator;

use Symfony\Component\Validator\Constraint;

#[\Attribute]
class Adult extends Constraint
{
    public string $message = 'Vous devez avoir au moins 18 ans pour vous inscrire.';
}