<?php

namespace App\Core;

final class Router
{
    private array $routes = [];

    public function get(string $pattern, string $controller, string $action, ?array $roles = null, bool $guestOnly = false): void
    {
        $this->add('GET', $pattern, $controller, $action, $roles, $guestOnly);
    }

    public function post(string $pattern, string $controller, string $action, ?array $roles = null, bool $guestOnly = false): void
    {
        $this->add('POST', $pattern, $controller, $action, $roles, $guestOnly);
    }

    private function add(string $method, string $pattern, string $controller, string $action, ?array $roles, bool $guestOnly): void
    {
        $this->routes[$method][] = compact('pattern', 'controller', 'action', 'roles', 'guestOnly');
    }

    public function run(): void
    {
        $method = Request::method();
        $path = $this->currentPath();

        foreach ($this->routes[$method] ?? [] as $route) {
            $regex = preg_replace_callback('/\{([a-zA-Z_]+)\}/', static fn(array $match): string => '(?P<' . $match[1] . '>[^/]+)', $route['pattern']);
            if (!preg_match('#^' . $regex . '$#', $path, $matches)) {
                continue;
            }

            $this->authorize($route['roles'], $route['guestOnly']);

            if ($method === 'POST' && !Csrf::validate(Request::input('_csrf', ''))) {
                $this->forbidden('Token keamanan tidak valid. Muat ulang halaman dan coba lagi.');
            }

            $params = [];
            foreach ($matches as $key => $value) {
                if (is_string($key)) {
                    $params[$key] = $value;
                }
            }

            $controller = new $route['controller']();
            $controller->{$route['action']}(...$params);
            return;
        }

        $this->notFound();
    }

    private function authorize(?array $roles, bool $guestOnly): void
    {
        if ($guestOnly && Auth::check()) {
            Response::redirect('/');
        }

        if ($roles === null) {
            return;
        }

        if (!Auth::check()) {
            Flash::set('danger', 'Silakan masuk terlebih dahulu.');
            Response::redirect('/masuk');
        }

        if (!Auth::hasRole($roles)) {
            $this->forbidden('Anda tidak memiliki akses ke halaman ini.');
        }
    }

    private function forbidden(string $message): void
    {
        Response::status(403);
        View::render('errors.403', ['title' => 'Akses ditolak', 'pesan' => $message]);
        exit;
    }

    private function notFound(): void
    {
        Response::status(404);
        View::render('errors.404', ['title' => 'Halaman tidak ditemukan']);
        exit;
    }

    private function currentPath(): string
    {
        $uri = rawurldecode((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH));
        $scriptDir = dirname(str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/index.php'));
        $scriptDir = rtrim($scriptDir === '.' ? '' : $scriptDir, '/');
        if ($scriptDir !== '' && str_starts_with($uri, $scriptDir)) {
            $uri = substr($uri, strlen($scriptDir));
        }
        $uri = '/' . ltrim($uri, '/');
        return $uri === '' ? '/' : $uri;
    }
}
