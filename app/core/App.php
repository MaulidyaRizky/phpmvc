<?php

class App {

    protected $controller = 'Home'; 
    protected $method = 'index';    
    protected $params = []; 
    public function __construct()
    {
        $url = $this->parseURL();
        


        if (isset($url[0])) {
            $controllerName = ucfirst(strtolower($url[0])); 
            $controllerPath = '../app/controllers/' . $controllerName . '.php';

            if (file_exists($controllerPath)) {
                $this->controller = $controllerName;
                unset($url[0]); // Hapus segmen controller dari array URL
            } 
            
        }
        require_once '../app/controllers/' . $this->controller . '.php';
        $this->controller = new $this->controller;


        
        
        if (isset($url[1])) {
            if (method_exists($this->controller, $url[1])) {
                $this->method = $url[1];
                unset($url[1]); 
            }
        }


        if (!empty($url)) {
            
            $this->params = array_values($url); 
        }


        call_user_func_array([$this->controller, $this->method], $this->params);

    } 
    
    public function parseURL()
    {
        if (isset($_GET['url'])) {
            $url = filter_var($_GET['url'], FILTER_SANITIZE_URL);
                        $url = explode('/', trim($url, '/'));
            
            return $url;
        }
        
        return []; 
    }

} 
