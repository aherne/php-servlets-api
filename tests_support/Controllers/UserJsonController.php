<?php

namespace Test\Lucinda\STDOUT\Support\Controllers;

use Lucinda\MVC\Controller\ViewAware;
use Lucinda\MVC\Response\View;
use Lucinda\STDOUT\Validators\ValidatedRequest;

/**
 * Exposes validated route and path values for JSON dispatch assertions
 */
final class UserJsonController implements ViewAware
{
    /**
     * Initializes the user json controller fixture and its retained inputs
     *
     * @param ValidatedRequest $validatedRequest Validated route and response
     * format for this request
     */
    public function __construct(
        /**
         * Validated route and response format for this request
         */
        private ValidatedRequest $validatedRequest
    ) {
    }

    /**
     * Runs the controlled listener or controller used by dispatch assertions
     *
     * @return View Resolved run produced by this user json controller
     */
    public function run(): View
    {
        return new View([
            "route" => $this->validatedRequest->getRoute(),
            "path" => $this->validatedRequest->getPathParameters(),
            "validated" => $this->validatedRequest->getValidationResults(),
        ]);
    }
}
