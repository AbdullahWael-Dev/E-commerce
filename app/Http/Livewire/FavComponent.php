<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Gloudemans\Shoppingcart\Facades\Cart;

class FavComponent extends Component
{
    public function destroy($rowId)
    {
        Cart::instance('wishlist')->remove($rowId);
        session()->flash('message', 'Item Has been Removed');
    }
    public function render()
    {
        return view('livewire.fav-component')->layout('layouts.front');
    }
}
