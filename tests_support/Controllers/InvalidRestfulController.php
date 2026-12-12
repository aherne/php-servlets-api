<?php

namespace Test\Lucinda\STDOUT\Support\Controllers;

use Lucinda\STDOUT\Restful;

/**
 * Exercises rejection of an invalid REST handler declaration
 */
final class InvalidRestfulController implements Restful
{
    /**
     * Handles the controlled REST request used by controller-dispatch
     * assertions
     *
     * @return string Value selected by the supplied key, or the
     * operation-specific fallback
     */
    public function get(): string
    {
        return "invalid";
    }
}
