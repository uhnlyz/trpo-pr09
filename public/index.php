<?php
declare(strict_types=1);
require __DIR__.'/../src/bootstrap.php';
session_start();
$root=dirname(__DIR__);

$cartCount=0;
try {
    $router=new App\Core\Router($root.'/dataset/routes.csv');
    $router->add('GET','/product','CatalogController','show');
    $categories=new App\Repositories\JsonCategoryRepository($root.'/dataset/categories.json');
    $products=new App\Repositories\JsonProductRepository($root.'/dataset/products.json',$categories);
    $controllers=[
        'HomeController'=>new App\Controllers\HomeController(jsonData($root.'/dataset/pages.json')),
        'CatalogController'=>new App\Controllers\CatalogController($products,$categories),
        'ErrorController'=>new App\Controllers\ErrorController()
    ];
    $cart=new App\Services\CartService($products);
    $controllers['CartController']=new App\Controllers\CartController($cart);
    $router->add('GET','/cart','CartController','index');
    foreach(['add','update','remove'] as $action)$router->add('POST','/cart/'.$action,'CartController',$action);
    $cartCount=$cart->count();

    $method=$_SERVER['REQUEST_METHOD']??'GET'; $path=parse_url($_SERVER['REQUEST_URI']??'/',PHP_URL_PATH)?:'/';
    $route=$router->dispatch($method,$path);

    if($route===null)$result=$controllers['ErrorController']->notFound();
    else {[$controller,$action]=$route;$result=$controllers[$controller]->$action();}
} catch(Throwable $ex) {
    $result=render('error',['title'=>'Ошибка приложения','message'=>'Проверьте данные проекта.'],500);
    error_log($ex->getMessage());
}
http_response_code($result['status']);
extract($result['data'],EXTR_SKIP);
ob_start(); require $root.'/views/'.$result['view'].'.php'; $content=ob_get_clean();
require $root.'/views/layout.php';
