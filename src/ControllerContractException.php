<?php

namespace Lucinda\STDOUT;

/**
 * Reports an HTTP controller handler with an invalid public contract.
 *
 * Retains the original failure as the previous exception when wrapping it.
 */
final class ControllerContractException extends \LogicException
{
}
