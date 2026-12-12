<?php

namespace Test\Lucinda\STDOUT\Support\RouteValidators;

use Lucinda\STDOUT\Validators\ParameterValidator;

/**
 * Checks the controlled positive-integer route parameter rule
 */
final class PositiveIntegerValidator implements ParameterValidator
{
    /**
     * Rejects unsupported or inconsistent values before further processing
     *
     * @param mixed $value Controlled value supplied by this test fixture
     * @return mixed Resolved validate produced by this positive integer
     * validator
     */
    public function validate(mixed $value): mixed
    {
        if (!is_numeric($value) || (int) $value <= 0) {
            return null;
        }

        return (int) $value;
    }
}
