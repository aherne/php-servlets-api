<?php

namespace Test\Lucinda\STDOUT\Support\EventListeners;

use Lucinda\MVC\EventListener;
use Lucinda\MVC\EventListener\UnFaceted;
use Test\Lucinda\STDOUT\Support\TestHelper;

/**
 * Records the start-stage callback used by HTTP lifecycle tests
 */
final class StartTracker implements UnFaceted
{
    /**
     * Runs the controlled listener or controller used by dispatch assertions
     *
     * @return void
     */
    public function run(): void
    {
        TestHelper::logEvent("start");
    }
}
