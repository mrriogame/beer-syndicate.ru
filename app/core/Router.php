<?php
namespace App\Core;

class Router
{
    private string $url;
    private array $routes = [
        'GET' => [],
        'POST' => [],
    ];

    private array $dynamicRoutes = [
        'GET' => [],
        'POST' => [],
    ];

    public function __construct(string $url)
    {
        $this->url = '/' . trim($url, '/');
        if ($this->url === '//') {
            $this->url = '/';
        }
    }

    public function get(string $path, string $action): void
    {
        if (strpos($path, '{') !== false) {
            $this->addDynamicRoute('GET', $path, $action);
        } else {
            $this->routes['GET'][$path] = $action;
        }
    }

    public function post(string $path, string $action): void
    {
        if (strpos($path, '{') !== false) {
            $this->addDynamicRoute('POST', $path, $action);
        } else {
            $this->routes['POST'][$path] = $action;
        }
    }

    private function addDynamicRoute(string $method, string $path, string $action): void
    {
        // Превращаем "/profile/{id}" в регулярку
        $regex = preg_replace('#\{[^/]+\}#', '([^/]+)', $path);
        $regex = '#^' . $regex . '$#';

        $this->dynamicRoutes[$method][] = [
            'regex' => $regex,
            'action' => $action,
            'path'  => $path,
        ];
    }

    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $routes = $this->routes[$method] ?? [];
        $dynamic = $this->dynamicRoutes[$method] ?? [];

        // --- СНАЧАЛА ИЩЕМ ТОЧНОЕ СОВПАДЕНИЕ ---
        if (isset($routes[$this->url])) {
            $this->callAction($routes[$this->url], []);
            return;
        }

        // --- ПОТОМ ИЩЕМ ДИНАМИЧЕСКИЕ МАРШРУТЫ ---
        foreach ($dynamic as $route) {
            if (preg_match($route['regex'], $this->url, $matches)) {
                array_shift($matches); // первый элемент — вся строка
                $this->callAction($route['action'], $matches);
                return;
            }
        }

        // Если ничего не нашли
        http_response_code(404);
        echo '404 — страница не найдена';
    }

    private function callAction(string $action, array $params): void
    {
        [$controllerName, $methodName] = explode('@', $action);
        $controllerClass = '\\App\\Controllers\\' . $controllerName;

        $controllerFile  = BASE_PATH . '/app/controllers/' . $controllerName . '.php';

        if (!class_exists($controllerClass)) {
            if (file_exists($controllerFile)) {
                require_once $controllerFile;
            } else {
                http_response_code(500);
                echo "Controller file not found: $controllerFile";
                return;
            }
        }

        if (!class_exists($controllerClass)) {
            http_response_code(500);
            echo "Controller class not found: $controllerClass";
            return;
        }

        $controller = new $controllerClass();

        if (!method_exists($controller, $methodName)) {
            http_response_code(500);
            echo "Method $methodName not found in controller $controllerClass";
            return;
        }

        // передаём параметры (например id)
        $controller->{$methodName}(...$params);
    }
}
