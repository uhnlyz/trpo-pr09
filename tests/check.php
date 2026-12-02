<?php
declare(strict_types=1);
require dirname(__DIR__).'/src/bootstrap.php';
$root=dirname(__DIR__);
function check(bool $ok,string $label): void { if(!$ok)throw new RuntimeException($label);echo "OK: $label\n"; }
$categories=new App\Repositories\JsonCategoryRepository($root.'/dataset/categories.json');
$products=new App\Repositories\JsonProductRepository($root.'/dataset/products.json',$categories);
check($products->find(1)!==null && $products->find(99999)===null,'Поиск id');

$_SESSION=[];$cart=new App\Services\CartService($products);
foreach(jsonData($root.'/dataset/cart_scenarios.json') as $case){
    $_SESSION['cart']=[];
    foreach($case['steps'] as $step){$parts=explode(':',$step);$id=(int)$parts[1];match($parts[0]){'add'=>$cart->add($id),'remove'=>$cart->remove($id),'set'=>$cart->update($id,(int)$parts[2])};}
    check(($_SESSION['cart']??[])==$case['expected'],implode(', ',$case['steps']));
}
$cart->clear();$cart->add(1);check($cart->total()===900,'Итог');



