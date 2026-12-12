<?php

namespace Test\Lucinda\STDOUT\Exceptions;

use Lucinda\UnitTest\Validator\Objects;
use Lucinda\UnitTest\Validator\Strings;
use Lucinda\STDOUT\Exceptions\PathNotFoundException;

class PathNotFoundExceptionTest
{
    public function testException()
    {
        $object = new PathNotFoundException("missing route");
        return [
            (new Objects(
                $object
            ))->assertInstanceOf(
                \Lucinda\STDOUT\Exceptions\PathNotFoundException::class
            ),
            (new Strings($object->getMessage()))->assertEquals("missing route"),
        ];
    }
}
