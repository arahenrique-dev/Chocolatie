<?php

namespace App\Validator;

use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;

class AdultValidator extends ConstraintValidator
{
    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$value instanceof \DateTimeInterface) {
            return;
        }

        $today = new \DateTime();
        $age = $today->diff($value)->y;

        if ($age < 18) {
            $this->context->buildViolation($constraint->message)
                ->addViolation();
        }
    }
}