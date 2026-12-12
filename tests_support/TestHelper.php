<?php

namespace Test\Lucinda\STDOUT\Support;

use Lucinda\MVC\EventScheduler;
use Lucinda\MVC\XmlReader\Element;
use Lucinda\STDOUT\Application;
use Lucinda\STDOUT\Request;

/**
 * Owns private files and subprocess helpers used by the package dispatch tests
 */
final class TestHelper
{
    /**
     * Resolves a path beneath the package's controlled fixture directory
     *
     * @param string $path Filesystem path inspected or loaded by this operation
     * @return string Resolved fixtures path produced by this test helper
     */
    public static function fixturesPath(string $path = ""): string
    {
        $root = dirname(__DIR__) . '/tests_config/fixtures';
        return $path ? $root . DIRECTORY_SEPARATOR . $path : $root;
    }

    /**
     * Resolves the fixture's root XML configuration path
     *
     * @return string Resolved root xml path produced by this test helper
     */
    public static function rootXmlPath(): string
    {
        return self::fixturesPath("root.xml");
    }

    /**
     * Builds application configuration from the isolated fixture XML
     *
     * @return Application Resolved application produced by this test helper
     */
    public static function application(): Application
    {
        return new Application(self::rootXmlPath());
    }

    /**
     * Builds simulated server variables with the supplied overrides
     *
     * @param array<string, string> $overrides Server variables replacing the
     * default simulated request values
     * @return array<string, string> Ordered values assembled by this test
     * helper
     */
    public static function requestServer(array $overrides = []): array
    {
        return array_replace([
            "HTTP_HOST" => "www.test.local",
            "HTTP_USER_AGENT" => "Lucinda Test Agent",
            "HTTP_ACCEPT" => "text/html,application/json",
            "HTTP_ACCEPT_LANGUAGE" => "en-US",
            "HTTP_ACCEPT_ENCODING" => "gzip",
            "HTTP_CONNECTION" => "keep-alive",
            "HTTP_X_REQUESTED_WITH" => "XMLHttpRequest",
            "SERVER_ADMIN" => "admin@test.local",
            "SERVER_SOFTWARE" => "PHP Built-In Server",
            "SERVER_NAME" => "www.documentation.local",
            "SERVER_ADDR" => "127.0.0.1",
            "SERVER_PORT" => "8080",
            "REMOTE_HOST" => "client.local",
            "REMOTE_ADDR" => "127.0.0.2",
            "REMOTE_PORT" => "59300",
            "REQUEST_URI" => "/users",
            "REQUEST_METHOD" => "GET",
            "DOCUMENT_ROOT" => "/var/www/html/project",
            "SCRIPT_FILENAME" => "/var/www/html/project/index.php",
            "QUERY_STRING" => "",
        ], $overrides);
    }

    /**
     * Updates the request globals setting used by this component
     *
     * @param array<string, string> $server Server metadata or configuration
     * supplied to this operation
     * @param array<string, mixed> $get Simulated query-string parameters used
     * to construct the request
     * @param array<string, mixed> $post Simulated form parameters used to
     * construct the request
     * @param array<string, mixed> $files Simulated uploaded-file values used to
     * construct the request
     */
    public static function setRequestGlobals(
        array $server,
        array $get = [],
        array $post = [],
        array $files = []
    ): void {
        $_SERVER = $server;
        $_GET = $get;
        $_POST = $post;
        $_FILES = $files;
    }

    /**
     * Builds the controlled request used by the surrounding test scenario
     *
     * @param array<string, string> $server Server metadata or configuration
     * supplied to this operation
     * @param array<string, mixed> $get Simulated query-string parameters used
     * to construct the request
     * @param array<string, mixed> $post Simulated form parameters used to
     * construct the request
     * @param array<string, mixed> $files Simulated uploaded-file values used to
     * construct the request
     * @return Request Resolved request produced by this test helper
     */
    public static function request(
        array $server,
        array $get = [],
        array $post = [],
        array $files = []
    ): Request {
        self::setRequestGlobals($server, $get, $post, $files);
        return new Request();
    }

    /**
     * Creates an element node with controlled attributes and children
     *
     * @param string $xml XML fixture used to configure the API under test
     * @return Element Resolved element produced by this test helper
     */
    public static function element(string $xml): Element
    {
        return new Element(simplexml_load_string($xml));
    }

    /**
     * Creates a private temporary file for the surrounding test scenario
     *
     * @param string $name Name identifying the selected entry
     * @param string $content Source or rendered text processed by this
     * component
     * @return string Resolved temp file produced by this test helper
     */
    public static function tempFile(
        string $name,
        string $content = "fixture"
    ): string {
        $path = self::fixturesPath($name);
        file_put_contents($path, $content);
        return $path;
    }

    /**
     * Resolves the private file used to record lifecycle events
     *
     * @return string Resolved log path produced by this test helper
     */
    public static function logPath(): string
    {
        return __DIR__ . '/runtime/front-controller.log';
    }

    /**
     * Evaluates reset front controller log for the test helper
     *
     * @return void
     */
    public static function resetFrontControllerLog(): void
    {
        file_put_contents(self::logPath(), "");
    }

    /**
     * Evaluates log event for the test helper
     *
     * @param string $message Diagnostic label attached to the assertion result
     * @return void
     */
    public static function logEvent(string $message): void
    {
        file_put_contents(self::logPath(), $message . PHP_EOL, FILE_APPEND);
    }

    /**
     * Evaluates event scheduler for the test helper
     *
     * @return EventScheduler Resolved event scheduler produced by this test
     * helper
     */
    public static function eventScheduler(): EventScheduler
    {
        return new EventScheduler();
    }

    /**
     * Evaluates reset session state for the test helper
     *
     * @return void
     */
    public static function resetSessionState(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_write_close();
        }
        $_SESSION = [];
        $_COOKIE = [];
        session_id("");
        session_name("PHPSESSID");
    }
}
