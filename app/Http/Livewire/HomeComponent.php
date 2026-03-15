<?php

namespace App\Http\Livewire;

use App\Models\Product;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Gloudemans\Shoppingcart\Facades\Cart;

class HomeComponent extends Component
{
    public function addToWishlist($product_id, $product_name, $product_price)
    {
        $cart = Cart::instance('wishlist')->add($product_id, $product_name, 1, $product_price)->associate('App\Models\Product');
    }
    public function removeFromWishlist($product_id)
    {
        foreach (Cart::instance('wishlist')->content() as $witem) {
            if ($witem->id == $product_id) {
                Cart::instance('wishlist')->remove($witem->rowId);
            }
        }
    }
    public function render()
    {
        $nproducts = Product::OrderBy('created_at', 'DESC')->take(10)->get();
        $Mproducts = Product::OrderBy('created_at', 'DESC')->where('category_id', '1')->take(10)->get();
        $Wproducts = Product::OrderBy('created_at', 'DESC')->where('category_id', '2')->take(10)->get();
        $Aproducts = Product::OrderBy('created_at', 'DESC')->where('category_id', '3')->take(10)->get();
        if(Auth::check()){
            Cart::instance('wishlist')->store(Auth::user()->email);
        }
        return view('livewire.home-component', ['nproducts' => $nproducts, 'Mproducts' => $Mproducts, 'Wproducts' => $Wproducts, 'Aproducts' => $Aproducts])->layout('layouts.front');
    }
}
