<?php

namespace Lucinda\STDOUT\Exceptions;

use Lucinda\STDOUT\Application;

/**
 * Reports that no configured route matches the requested application path
 */
class PathNotFoundException extends \Exception
{
}
