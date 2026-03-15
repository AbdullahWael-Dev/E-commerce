<?php

namespace App\Http\Livewire;

use App\Models\Size;
use App\Models\Product;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Gloudemans\Shoppingcart\Facades\Cart;

class ProfileComponent extends Component
{
    public $slug;
    public $qty;
    public $size;
    public function mount($slug){
        $this->slug = $slug;
        $this->qty = 1;
    }

    public function store($product_id,$product_name,$product_price){
        try {
                    Cart::instance('cart')->add($product_id,$product_name,$this->qty,$product_price,['size' => $this->size])->associate('App\Models\Product');

        } catch (\Throwable $th) {
            //throw $th;
        }
        $product = Product::where('slug',$this->slug)->first();
        return redirect()->route('profile',$product->slug)->with('message','Add Cart Successfully');
    }
    public function increaseQuantity()
    {
        $this->qty++;
    }
    public function decreaseQuantity()
    {
        if($this->qty > 1){
            $this->qty--;
        }
    }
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
        if(Auth::check()){
            Cart::instance('cart')->store(Auth::user()->email);
        }
        $product = Product::where('slug',$this->slug)->first();
        // $sizes = Size::where('product_id',$product->id)->get();
        if(Auth::check()){
            Cart::instance('wishlist')->store(Auth::user()->email);
        }
        $related_product = Product::where('category_id',$product->category_id)->where('id','!=',$product->id)->inRandomOrder()->limit(5)->get();
        return view('livewire.profile-component',['product'=> $product , 'related_product' => $related_product])->layout('layouts.front');;
    }
}
