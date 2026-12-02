<?php
declare(strict_types=1);
namespace App\Core;
final class Router {
    private array $routes = [];
    public function __construct(string $file) {
        $handle = fopen($file,'rb');
        if (!$handle) throw new \RuntimeException('Не найден routes.csv');
        fgetcsv($handle,0,';','"','');
        while (($row=fgetcsv($handle,0,';','"',''))!==false) {
            if (count($row)===4) $this->add(...$row);
        }
        fclose($handle);
    }
    public function add(string $method,string $path,string $controller,string $action): void {
        $this->routes[$method][$path]=[$controller,$action];
    }
    public function dispatch(string $method,string $path): ?array { return $this->routes[$method][$path]??null; }
}
