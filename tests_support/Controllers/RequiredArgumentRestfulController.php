<?php

namespace Test\Lucinda\STDOUT\Support\Controllers;

use Lucinda\MVC\Response\View;
use Lucinda\STDOUT\Restful;

/**
 * Exercises rejection of a REST handler requiring arguments
 */
final class RequiredArgumentRestfulController implements Restful
{
    /**
     * Handles the controlled REST request used by controller-dispatch
     * assertions
     *
     * @param string $id Identifier used to locate the configured entry
     * @return ?View Value selected by the supplied key, or the
     * operation-specific fallback
     */
    public function get(string $id): ?View
    {
        return null;
    }
}
