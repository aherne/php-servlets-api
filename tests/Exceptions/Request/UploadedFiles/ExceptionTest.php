<?php

namespace Test\Lucinda\STDOUT\Exceptions\Request\UploadedFiles;

use Lucinda\UnitTest\Validator\Objects;
use Lucinda\UnitTest\Validator\Strings;
use Lucinda\STDOUT\Exceptions\Request\UploadedFiles\Exception;

class ExceptionTest
{
    public function testException()
    {
        $object = new Exception("upload failed");
        return [
            (new Objects(
                $object
            ))->assertInstanceOf(
                Exception::class
            ),
            (new Strings($object->getMessage()))->assertEquals("upload failed"),
        ];
    }
}
