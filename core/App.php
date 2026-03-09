<?php

class App {

    private $router;

    public function __construct($router) {
        $this->router = $router;
    }

    public function run() {
        $this->router->run();
    }
}