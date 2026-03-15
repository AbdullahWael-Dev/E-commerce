<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $count_all = Order::count();
        $count_order_ordered = Order::where('status', 'ordered')->count();
        $count_order_canceled = Order::where('status', 'canceled')->count();
        $count_order_Completed = Order::where('status', 'Completed')->count();
        $orders = Order::orderBy('created_at','DESC')->get()->take(8);
        if ($count_order_ordered == 0) {
            $nspacount_order_ordered = 0;
        } else {
            $nspacount_order_ordered = number_format($count_order_ordered / $count_all * 100);
        }

        if ($count_order_canceled == 0) {
            $nspacount_order_canceled = 0;
        } else {
            $nspacount_order_canceled = number_format($count_order_canceled / $count_all * 100);
        }

        if ($count_order_Completed == 0) {
            $nspacount_order_completed = 0;
        } else {
            $nspacount_order_completed = number_format($count_order_Completed / $count_all * 100);
        }


        $chartjs_2 = app()->chartjs
            ->name('pieChartTest')
            ->type('pie')
            ->size(['width' => 340, 'height' => 200])
            ->labels(['Orders Canceled', 'Orders Ordered', 'Orders Delivered'])
            ->datasets([
                [
                    'backgroundColor' => ['#ec5858', '#81b214', '#ff9642'],
                    'data' => [$nspacount_order_canceled, $nspacount_order_ordered, $nspacount_order_completed]
                ]
            ])
            ->options([]);

        return view('dashboard/index', compact( 'chartjs_2','orders'));
    }
}
