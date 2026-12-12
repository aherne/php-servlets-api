<?php

namespace Test\Lucinda\STDOUT\Exceptions;

use Lucinda\UnitTest\Validator\Objects;
use Lucinda\UnitTest\Validator\Strings;
use Lucinda\STDOUT\Exceptions\MethodNotAllowedException;

class MethodNotAllowedExceptionTest
{
    public function testException()
    {
        $object = new MethodNotAllowedException("GET only");
        return [
            (new Objects(
                $object
            ))->assertInstanceOf(
                \Lucinda\STDOUT\Exceptions\MethodNotAllowedException::class
            ),
            (new Strings($object->getMessage()))->assertEquals("GET only"),
        ];
    }
}
