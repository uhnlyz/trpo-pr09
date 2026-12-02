<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Services\CartService;
final class CartController {
    public function __construct(private CartService $cart) {}
    public function index(): array {
        $message=$_SESSION['cart_message']??'';unset($_SESSION['cart_message']);
        return \render('cart/index',['title'=>'Корзина','lines'=>$this->cart->lines(),'total'=>$this->cart->total(),'message'=>$message]);
    }
    public function add(): never { if(!$this->cart->add(\number($_POST,'product_id')))$_SESSION['cart_message']='Товар не найден или достигнут предел количества.';\redirect('/cart'); }
    public function update(): never { if(!$this->cart->update(\number($_POST,'product_id'),\number($_POST,'quantity')))$_SESSION['cart_message']='Некорректное количество или товар.';\redirect('/cart'); }
    public function remove(): never { $this->cart->remove(\number($_POST,'product_id'));\redirect('/cart'); }
}
