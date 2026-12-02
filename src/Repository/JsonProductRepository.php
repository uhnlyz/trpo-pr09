<?php
declare(strict_types=1);
namespace App\Repositories;
use App\Models\Product;
final class JsonProductRepository {
    public function __construct(private string $file,private JsonCategoryRepository $categories) {}
    public function all(): array {
        $names=[]; foreach($this->categories->all() as $c)$names[$c->id]=$c->name;
        $result=[];
        foreach(\jsonData($this->file) as $row){
            $id=(int)$row['id'];
            $categoryId=(int)($row['category_id']??([1=>1,2=>2,3=>3,4=>3][$id]??0));
            $result[]=new Product($id,(string)$row['name'],(int)$row['price'],$categoryId,isset($row['stock'])?(int)$row['stock']:null,$names[$categoryId]??'Без категории');
        }
        return $result;
    }
    public function find(int $id): ?Product { foreach($this->all() as $p) if($p->id===$id)return $p;return null; }
    public function filtered(?int $category,string $sort): array {
        $items=$this->all();
        if($category!==null)$items=array_values(array_filter($items,static fn(Product $p)=>$p->categoryId===$category));
        usort($items,$sort==='price'||$sort==='price_asc'?static fn(Product $a,Product $b)=>$a->price<=>$b->price:static fn(Product $a,Product $b)=>strnatcasecmp($a->name,$b->name));
        return $items;
    }
}
