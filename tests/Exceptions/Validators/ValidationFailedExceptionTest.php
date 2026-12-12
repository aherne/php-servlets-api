<?php

namespace Test\Lucinda\STDOUT\Exceptions\Validators;

use Lucinda\UnitTest\Validator\Objects;
use Lucinda\UnitTest\Validator\Strings;
use Lucinda\STDOUT\Exceptions\Validators\ValidationFailedException;

class ValidationFailedExceptionTest
{
    public function testException()
    {
        $object = new ValidationFailedException("invalid parameter");
        return [
            (new Objects(
                $object
            ))->assertInstanceOf(
                ValidationFailedException::class
            ),
            (new Strings(
                $object->getMessage()
            ))->assertEquals("invalid parameter"),
        ];
    }
}
