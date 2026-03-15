<?php

namespace App\Http\Livewire;

use App\Models\Order;
use Livewire\Component;

class UserOrderTrackingComponent extends Component
{
    public $orderId;
    public function searchOrder(){
        $order = Order::find($this->orderId);
        if($order){
            return redirect()->route('user.orderdetails',$this->orderId);
        } else {
            return redirect()->route('user.ordertracking')->with('message','There is no order with this number');
        }
    }
    public function render()
    {
        return view('livewire.user-order-tracking-component')->layout('layouts.front');
    }
}
