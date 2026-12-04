<?php
namespace Recras;

/**
 * Fake Recras host for tests.
 *
 * Intercepts every outgoing WordPress HTTP request (via the `pre_http_request` filter), so tests never hit
 * a real Recras instance. Requests to `https://<instance>/api2/<uri>` are answered from the routes below;
 * any other request fails with a WP_Error, so a missing fixture is noticed instead of silently going online.
 *
 * Usage in a test:
 *   FakeRecrasApi::on('producten', [...]); // Override a route for this test
 *   FakeRecrasApi::on('~^arrangementen/\d+$~', fn() => [...]); // Regex route, callable response
 *   FakeRecrasApi::on('arrangementen/1337', ['error' => 404, 'message' => 'Not found'], 404);
 *   FakeRecrasApi::unreachable('cURL error 28: Connection timed out');
 *   FakeRecrasApi::requests(); // URLs requested so far
 *
 * Overrides and the request log are reset before every test (see WordPressUnitTestCase::set_up).
 */
class FakeRecrasApi
{
    private const PRIORITY = 100; // Run after tests' own pre_http_request filters, so those still win

    /** @var array<int, array{pattern: string, body: mixed, status: int}> */
    private static array $overrides = [];
    private static ?string $unreachable = null;
    /** @var string[] */
    private static array $requests = [];

    public static function install(): void
    {
        if (!has_filter('pre_http_request', [self::class, 'handle'])) {
            add_filter('pre_http_request', [self::class, 'handle'], self::PRIORITY, 3);
        }
    }

    public static function reset(): void
    {
        self::$overrides = [];
        self::$unreachable = null;
        self::$requests = [];
    }

    /**
     * Register a response for an API path (relative to /api2/, including query string).
     * A pattern starting with ~ is treated as a regex. A callable body receives (array $matches, string $url).
     */
    public static function on(string $pattern, mixed $body, int $status = 200): void
    {
        // Prepend, so the most recent override wins
        array_unshift(self::$overrides, ['pattern' => $pattern, 'body' => $body, 'status' => $status]);
    }

    /**
     * Make every request fail as if the host can't be reached
     */
    public static function unreachable(string $message = 'cURL error 28: Connection timed out'): void
    {
        self::$unreachable = $message;
    }

    /**
     * @return string[]
     */
    public static function requests(): array
    {
        return self::$requests;
    }

    /**
     * @param false|array|\WP_Error $preempt
     * @return array|\WP_Error
     */
    public static function handle($preempt, array $args, string $url)
    {
        if ($preempt !== false) {
            // Another filter (e.g. one set up by a test) already answered this request
            return $preempt;
        }

        self::$requests[] = $url;

        if (self::$unreachable !== null) {
            return new \WP_Error('http_request_failed', self::$unreachable);
        }

        if (!preg_match('~^https://([a-z0-9.-]+\.recras\.(?:nl|com))(/.*)?$~', $url, $m)) {
            return new \WP_Error('http_request_failed', 'FakeRecrasApi: refusing non-Recras request to ' . $url);
        }
        $path = $m[2] ?? '/';

        if ($path === '/') {
            // Instance check on the settings page
            return self::response('<html><body>Recras</body></html>', 200, false);
        }

        if (strpos($path, '/api2/') !== 0) {
            return self::response('Not found', 404, false);
        }
        $uri = substr($path, strlen('/api2/'));

        foreach (array_merge(self::$overrides, self::defaultRoutes()) as $route) {
            $matches = self::match($route['pattern'], $uri);
            if ($matches === null) {
                continue;
            }
            $body = is_callable($route['body']) ? ($route['body'])($matches, $url) : $route['body'];
            return self::response($body, $route['status']);
        }

        return new \WP_Error('http_request_failed', 'FakeRecrasApi: no route for GET ' . $url);
    }

    private static function match(string $pattern, string $uri): ?array
    {
        if ($pattern[0] === '~') {
            return preg_match($pattern, $uri, $matches) ? $matches : null;
        }
        return $pattern === $uri ? [$uri] : null;
    }

    private static function response(mixed $body, int $status, bool $json = true): array
    {
        $requestsResponse = new \WpOrg\Requests\Response();
        $requestsResponse->status_code = $status;

        return [
            'headers' => ['content-type' => $json ? 'application/json' : 'text/html'],
            'body' => $json ? json_encode($body) : $body,
            'response' => ['code' => $status, 'message' => get_status_header_desc($status)],
            'cookies' => [],
            'filename' => null,
            'http_response' => new \WP_HTTP_Requests_Response($requestsResponse),
        ];
    }

    private static function notFound(): \Closure
    {
        return fn () => ['error' => 404, 'message' => 'Not found'];
    }

    /**
     * @return array<int, array{pattern: string, body: mixed, status: int}>
     */
    private static function defaultRoutes(): array
    {
        $packages = [
            5 => Fixtures::packageMultiday(),
            7 => Fixtures::package(),
        ];

        return [
            ['pattern' => 'arrangementen', 'body' => array_values($packages), 'status' => 200],
            [
                'pattern' => '~^arrangementen/(\d+)$~',
                'body' => fn (array $m) => $packages[(int) $m[1]] ?? (self::notFound())(),
                'status' => 200,
            ],
            ['pattern' => 'bookprocesses/book', 'body' => Fixtures::bookprocesses(), 'status' => 200],
            ['pattern' => 'contactformulieren', 'body' => [Fixtures::contactForm(17)], 'status' => 200],
            [
                'pattern' => '~^contactformulieren/(\d+)\?embed=Velden$~',
                'body' => fn (array $m) => (int) $m[1] === 1337 ? (self::notFound())() : Fixtures::contactForm((int) $m[1]),
                'status' => 200,
            ],
            ['pattern' => '~^instellingen/~', 'body' => (object) ['waarde' => 'yes'], 'status' => 200],
            ['pattern' => 'producten', 'body' => array_values(Fixtures::products()), 'status' => 200],
            ['pattern' => 'voucher_templates', 'body' => Fixtures::voucherTemplates(), 'status' => 200],
        ];
    }
}
