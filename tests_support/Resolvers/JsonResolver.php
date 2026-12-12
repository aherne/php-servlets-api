<?php

namespace Test\Lucinda\STDOUT\Support\Resolvers;

use Lucinda\MVC\Response\View;
use Lucinda\MVC\Response\ViewResolver;

/**
 * Serializes controlled view values for JSON response assertions
 */
final class JsonResolver implements ViewResolver
{
    /**
     * Resolves the selected input into its output representation
     *
     * @param View $view View data and optional template selected for rendering
     * @return string Resolved resolve produced by this json resolver
     */
    public function resolve(View $view): string
    {
        return json_encode($view->getData(), JSON_THROW_ON_ERROR);
    }
}
