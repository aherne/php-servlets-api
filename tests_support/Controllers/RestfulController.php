<?php

namespace Test\Lucinda\STDOUT\Support\Controllers;

use Lucinda\MVC\Response\View;
use Lucinda\STDOUT\Restful;

/**
 * Provides controlled GET and DELETE handlers for REST dispatch tests
 */
final class RestfulController implements Restful
{
    /**
     * Handles the controlled REST request used by controller-dispatch
     * assertions
     *
     * @return View Value selected by the supplied key, or the
     * operation-specific fallback
     */
    public function get(): View
    {
        return new View(["method" => "GET"], "resource");
    }

    /**
     * Handles the controlled REST request used by controller-dispatch
     * assertions
     *
     * @return void
     */
    public function delete(): void
    {
    }
}
