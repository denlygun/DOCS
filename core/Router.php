<?php

namespace core;

class Router
{
    protected $route;

    public function __construct($route)
    {
        $this->route = $route;
    }

    public function run(){
        $parts = explode('/', $this->route);

        $parts = array_filter($parts, function($part) {
            return strlen(trim($part)) > 0;
        });
        $parts = array_values($parts);

        if (empty($parts[0])) {
            $parts[0] = 'site';
            $parts[1] = 'index';
        }
        if (count($parts) == 1) {
            $parts[1] = 'index';
        }

        \core\Core::get()->moduleName = $parts[0];
        \core\Core::get()->actionName = $parts[1];

        $controller = 'controllers\\'.ucfirst($parts[0]).'Controller';
        $method = 'action'.ucfirst($parts[1]);

        if(class_exists($controller)){
            $controllerObject = new $controller();
            Core::get()->controllerObject = $controllerObject;

            if(method_exists($controllerObject, $method)) {
                $params = array_slice($parts, 2);

                error_log("Params passed to method: " . print_r($params, true));

                return $controllerObject->$method($params);
            }
            else {
                error_log("Method $method not found in $controller");
                $this->error(404);
            }
        } else {
            error_log("Controller $controller not found");
            $this->error(404);
        }
    }

    public function done(){
    }
    public function error($code){
        http_response_code($code);
        echo $code;
    }
}