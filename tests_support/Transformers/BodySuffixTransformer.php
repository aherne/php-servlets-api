<?php

namespace Test\Lucinda\STDOUT\Support\Transformers;

use Lucinda\MVC\EventListener;
use Lucinda\MVC\Response\Transformer\Body;

/**
 * Appends the controlled suffix used by response-transformer tests
 */
final class BodySuffixTransformer implements Body, EventListener
{
    /**
     * Transforms the controlled response body for transformer-order assertions
     *
     * @param string $source Source text consumed by the parser or conversion
     * operation
     * @return string Resolved transform produced by this body suffix
     * transformer
     */
    public function transform(string $source): string
    {
        return $source . "!";
    }
}
