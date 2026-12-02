<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Repositories\JsonProductRepository;
use App\Repositories\JsonCategoryRepository;
final class CatalogController {
    public function __construct(private JsonProductRepository $products,private JsonCategoryRepository $categories) {}
    public function index(): array {
        $raw=\input($_GET,'category');
        $category=$raw===''?null:(ctype_digit($raw)?(int)$raw:0);
        $sort=\input($_GET,'sort');
        if(!in_array($sort,['name','price','price_asc'],true))$sort='name';
        return \render('catalog/index',['title'=>'Каталог учебных товаров','products'=>$this->products->filtered($category,$sort),'categories'=>$this->categories->all(),'selectedCategory'=>$category,'sort'=>$sort]);
    }
    public function show(): array {
        $p=$this->products->find(\number($_GET,'id'));
        return $p?\render('catalog/product',['title'=>$p->name,'product'=>$p]):\render('not-found',['title'=>'Товар не найден'],404);
    }
}
