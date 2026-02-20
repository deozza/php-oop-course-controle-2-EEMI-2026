<?php 

namespace Api\Lib\Http;

class Router
{
    const string ROUTES_CONFIG_FILE_URL = __DIR__.'/../../config/routes.json';
    const string CONTROLLERS_NAMESPACE = 'Api\\Controllers\\';

    public static function run(Request $request): Response
    {
        $config = self::getConfig();
        foreach ($config as $route) {
            if ($this->checkUri($request, $route['uri']) && $this->checkMethod($request, $route['method'])) {
                return self::getControllerInstance($route['controller'])->handle($request);
            } else {
                continue;
            }
        }
        throw new \Exception("Route not found", 404);
    }

    private function checkUri(Request $request, string $uri): bool
    {
        return $request->getUri() === $uri;
    }

    private function checkMethod(Request $request, string $method): bool
    {
        return $request->getMethod() === $method;
    }

    private static function getControllerInstance(string $controller): \Api\Lib\Controller\AbstractController | null
    {
        $controllerClass = self::CONTROLLERS_NAMESPACE . $controller;
        if (class_exists($controllerClass)) {
            $controllerInstance =  new $controllerClass();
            if (is_sub_class_of($controllerInstance, AbstractController::class)) {
                return $controllerInstance;
            } else {
                throw new \Exception("Controller $controllerClass must extend AbstractController");
            }
        } else {
            throw new \Exception("Controller $controllerClass not found");
        }
    }

    private static function getConfig(): array
    {
        $config = self::ROUTES_CONFIG_FILE_URL;
        return json_decode(file_get_contents($config), true);
    }
}