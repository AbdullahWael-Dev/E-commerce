<?php

namespace App\Http\Controllers\Admin;

use App\Models\Order;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use RealRashid\SweetAlert\Facades\Alert;

class OrderController extends Controller
{

    public function index()
    {
        $orders = Order::paginate(100);
        return view('Dashboard.orders.index', compact('orders'));
    }


    public function show($id)
    {
        $order = Order::findorfail($id);
        return view('Dashboard.orders.show', compact('order'));
    }
    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        $order = Order::findorfail($request->id);
        $id = $request->id;
        $request->validate([
            'status' => 'required',
        ]);
        $order->update([
            'status' => $request->status,
        ]);
        Alert::success('Upadted Successfully');
        return redirect()->route('dashboard.orders.index');
    }


    public function destroy(Request $request)
    {
        Order::destroy($request->id);
        Alert::success('Deleted Successfully');
        return redirect()->route('dashboard.orders.index');
    }
}
