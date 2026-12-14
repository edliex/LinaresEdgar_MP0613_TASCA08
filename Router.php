<?php

namespace App;

/**
 * Classe Router: gestiona el registre de rutes, el càlcul automàtic del basePath
 * i l'enviament de cada petició al controlador i acció corresponents.
 */
class Router
{
    private array $routes = [];
    private string $basePath;

    /**
     * Calcula automàticament la carpeta base on està instal·lada l'aplicació.
     */
    public function __construct()
    {
        $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
        $this->basePath = rtrim($scriptDir, '/');

        if (!defined('BASE_PATH')) {
            define('BASE_PATH', $this->basePath);
        }
    }

    /**
     * Registra una ruta a la taula d'enrutament.
     */
    public function addRoute(string $method, string $path, string $controller, string $action): void
    {
        $this->routes[] = [
            'method'     => strtoupper($method),
            'path'       => $path,
            'controller' => $controller,
            'action'     => $action,
        ];
    }

    /**
     * Processa la petició HTTP actual i executa el controlador corresponent.
     */
    public function dispatch(): void
    {
        $requestMethod = $_SERVER['REQUEST_METHOD'];
        $requestPath   = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        // Eliminem el basePath de la URL per obtenir la ruta relativa
        if ($this->basePath !== '' && str_starts_with($requestPath, $this->basePath)) {
            $requestPath = substr($requestPath, strlen($this->basePath));
        }

        if ($requestPath === '' || $requestPath === false) {
            $requestPath = '/';
        }

        foreach ($this->routes as $route) {
            if ($route['method'] === $requestMethod && $this->matchPath($route['path'], $requestPath)) {
                $controllerName = $route['controller'];
                $actionName     = $route['action'];
                $controllerFile = __DIR__ . "/controllers/{$controllerName}.php";

                if (file_exists($controllerFile)) {
                    require_once $controllerFile;
                    $classe     = "App\\Controllers\\{$controllerName}";
                    $controller = new $classe();
                    $params     = $this->extractParams($route['path'], $requestPath);

                    if (method_exists($controller, $actionName)) {
                        $controller->$actionName(...$params);
                        return;
                    }
                }
            }
        }

        // Si cap ruta coincideix: pàgina 404
        $this->notFound();
    }

    /**
     * Comprova si la URL sol·licitada coincideix amb el patró de la ruta.
     */
    private function matchPath(string $routePath, string $requestPath): bool
    {
        $routePattern = preg_replace('/\{[^}]+\}/', '([^/]+)', $routePath);
        return preg_match("#^{$routePattern}$#", $requestPath) === 1;
    }

    /**
     * Extreu els valors dels paràmetres dinàmics de la URL (ex: {id}).
     */
    private function extractParams(string $routePath, string $requestPath): array
    {
        $routePattern = preg_replace('/\{[^}]+\}/', '([^/]+)', $routePath);
        preg_match("#^{$routePattern}$#", $requestPath, $matches);
        return array_slice($matches, 1);
    }

    /**
     * Mostra la pàgina d'error 404.
     */
    private function notFound(): void
    {
        http_response_code(404);
        $titol = '404 - Pàgina no trobada';
        require __DIR__ . '/views/home/404.php';
    }
}