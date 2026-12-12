<?php

namespace Lucinda\STDOUT\Exceptions;

use Lucinda\STDOUT\Restful;
use Lucinda\STDOUT\Request;

/**
 * Reports that a route or RESTful controller does not accept the request method
 */
class MethodNotAllowedException extends \Exception
{
}
