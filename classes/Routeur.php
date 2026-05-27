<?php

class Routeur
{
    private $request;

    private $routes = [
        '' => ['controller' => 'Home', 'method' => 'showHome'],
        'accueil' => ['controller' => 'Home', 'method' => 'showHome'],
        'home' => ['controller' => 'Home', 'method' => 'showHome'],
    ];

    public function __construct($request)
    {
        $this->request = trim((string) $request, '/');
    }

    public function renderController()
    {
        if (!isset($this->routes[$this->request])) {
            http_response_code(404);
            $view = new View('404');
            $view->render('Page introuvable | Your Request');
            return;
        }

        $controllerName = $this->routes[$this->request]['controller'];
        $method = $this->routes[$this->request]['method'];

        if (!class_exists($controllerName) || !method_exists($controllerName, $method)) {
            http_response_code(500);
            $view = new View('404');
            $view->render('Route indisponible | Your Request');
            return;
        }

        $controller = new $controllerName();
        $controller->$method();
    }
}
