<?php

namespace Test\Lucinda\STDOUT\Support\RouteValidators;

use Lucinda\STDOUT\Validators\ParameterValidator;

/**
 * Checks the controlled name-length rule used by route validation tests
 */
final class NameLengthValidator implements ParameterValidator
{
    /**
     * Rejects unsupported or inconsistent values before further processing
     *
     * @param mixed $value Controlled value supplied by this test fixture
     * @return mixed Resolved validate produced by this name length validator
     */
    public function validate(mixed $value): mixed
    {
        if (!is_string($value) || !preg_match("/^[a-z]+$/i", $value)) {
            return null;
        }

        return strlen($value);
    }
}
