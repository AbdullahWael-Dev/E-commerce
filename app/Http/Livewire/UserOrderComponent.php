<?php

namespace App\Http\Livewire;

use App\Models\Order;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;

class UserOrderComponent extends Component
{
    use WithPagination;
    public function render()
    {
        $orders = Order::where('user_id',Auth::user()->id)->paginate(50);
        return view('livewire.user-order-component',['orders'=>$orders])->layout('layouts.front');
    }
}
