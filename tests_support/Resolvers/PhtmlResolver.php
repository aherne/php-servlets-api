<?php

namespace Test\Lucinda\STDOUT\Support\Resolvers;

use Lucinda\MVC\Response\View;
use Lucinda\MVC\Response\ViewResolver;

/**
 * Resolves controlled template content for HTTP view assertions
 */
final class PhtmlResolver implements ViewResolver
{
    /**
     * Resolves the selected input into its output representation
     *
     * @param View $view View data and optional template selected for rendering
     * @return string Resolved resolve produced by this phtml resolver
     */
    public function resolve(View $view): string
    {
        $data = $view->getData();
        ob_start();
        include $view->getFile();
        return (string) ob_get_clean();
    }
}
