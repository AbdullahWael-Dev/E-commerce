<?php

namespace App\Http\Livewire;

use App\Models\Order;
use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class UserOrderDetailsComponent extends Component
{
    public $order_id;
    public function mount($order_id){
        $this->order_id = $order_id;
    }
    public function cancelOrder(){
        $order = Order::findorfail($this->order_id);
        $order->status = 'canceled';
        $order->canceled_date = DB::raw('CURRENT_DATE');
        $order->save();
        session()->flash('message','Order Has been Canceled!');
    }
    public function render()
    {
        $order = Order::where('user_id',Auth::user()->id)->findorfail($this->order_id);
        return view('livewire.user-order-details-component',['order'=>$order])->layout('layouts.front');
    }
}
