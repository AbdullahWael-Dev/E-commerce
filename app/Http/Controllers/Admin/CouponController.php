<?php

namespace App\Http\Controllers\Admin;

use App\Models\Coupon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use RealRashid\SweetAlert\Facades\Alert;

class CouponController extends Controller
{

    public function index()
    {
        $coupons = Coupon::paginate(100);
        return view('Dashboard.coupon.index', compact('coupons'));
    }

    public function create()
    {
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|max:255|unique:coupons,code',
            'type' => 'required',
            'value' => 'required',
            'cart_value' => 'required',
            'expiry' => 'required',
        ]);
        Coupon::create([
            'code' => $request->code,
            'type' => $request->type,
            'value' => $request->value,
            'cart_value' => $request->cart_value,
            'expiry_date' => $request->expiry,
        ]);
        Alert::success('Added Successfully');
        return redirect()->route('dashboard.coupon.index');
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        //
    }

    public function update(Request $request, $id)
    {
        $coupon = Coupon::findorfail($request->coupon_id);
        $id = $request->coupon_id;
        $request->validate([
            'code' => 'required|max:255|unique:coupons,code,' . $id,
        ]);

        $coupon->update([
            'code' => $request->code,
            'type' => $request->type,
            'value' => $request->value,
            'cart_value' => $request->cart_value,
            'expiry_date' => $request->expiry,
        ]);
        Alert::success('Upadted Successfully');
        return redirect()->route('dashboard.coupon.index');
    }

    public function destroy(Request $request)
    {
        Coupon::destroy($request->coupon_id);
        Alert::success('Deleted Successfully');
        return redirect()->route('dashboard.coupon.index');
    }
}
