<?php
declare(strict_types=1);
namespace App\Controllers;
final class HomeController {
    public function __construct(private array $pageData) {}
    public function index(): array { return \render('home/index',$this->pageData+['title'=>$this->pageData['store_name']]); }
    public function about(): array { return \render('home/about',$this->pageData+['title'=>'О магазине']); }
}
