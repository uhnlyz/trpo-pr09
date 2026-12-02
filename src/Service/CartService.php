<?php
declare(strict_types=1);
namespace App\Services;
use App\Repositories\JsonProductRepository;
final class CartService {
    public function __construct(private JsonProductRepository $products) {}
    public function add(int $id): bool {
        if(!$this->products->find($id))return false;
        $qty=(int)($_SESSION['cart'][$id]??0)+1;
        if($qty>999)return false;
        $_SESSION['cart'][$id]=$qty;return true;
    }
    public function update(int $id,int $qty): bool {
        if($qty<1||$qty>999||!isset($_SESSION['cart'][$id])||!$this->products->find($id))return false;
        $_SESSION['cart'][$id]=$qty;return true;
    }
    public function remove(int $id): void { unset($_SESSION['cart'][$id]); }
    public function clear(): void { unset($_SESSION['cart']); }
    public function lines(): array {
        $result=[];foreach($_SESSION['cart']??[] as $id=>$qty){
            $p=$this->products->find((int)$id);
            if($p&&$qty>0)$result[]=['product'=>$p,'quantity'=>$qty,'subtotal'=>$p->price*$qty];
        }return $result;
    }
    public function count(): int { return array_sum(array_column($this->lines(),'quantity')); }
    public function total(): int { return array_sum(array_column($this->lines(),'subtotal')); }
}
