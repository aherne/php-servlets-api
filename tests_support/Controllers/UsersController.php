<?php

namespace Test\Lucinda\STDOUT\Support\Controllers;

use Lucinda\MVC\Controller\ViewAware;
use Lucinda\MVC\Response\View;

/**
 * Supplies the controlled users response used by HTTP dispatch tests
 */
final class UsersController implements ViewAware
{
    /**
     * Runs the controlled listener or controller used by dispatch assertions
     *
     * @return View Resolved run produced by this users controller
     */
    public function run(): View
    {
        return new View(["message" => "Hello from controller"], "hello");
    }
}
