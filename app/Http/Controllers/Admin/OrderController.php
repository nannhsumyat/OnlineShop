<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    public function orders(){
        $orders = Order::all();
        $voucher_group = $orders->groupBy('vocher_no')->toArray();
        $order_data = [];
        foreach($voucher_group as $voucher){
            //dd($voucher_group);
            $orders_id = array_column($voucher,'id');
            $order_data[] = Order::whereIn('id', $orders_id)->where('status', 'Pending')->first();
        }
        return view('admin.orders.index', compact('order_data'));
    }

    public function orderAccept(){
        $orders = Order::all();
        $voucher_group = $orders->groupBy('vocher_no')->toArray();
        $order_data = [];
        foreach($voucher_group as $voucher){
            //dd($voucher_group);
            $orders_id = array_column($voucher,'id');
            $order_data[] = Order::whereIn('id', $orders_id)->where('status', 'Accept')->first();
        }
        return view('admin.orders.index', compact('order_data'));
    }

    public function orderComplete(){
        $orders = Order::all();
        $voucher_group = $orders->groupBy('vocher_no')->toArray();
        $order_data = [];
        foreach($voucher_group as $voucher){
            //dd($voucher_group);
            $orders_id = array_column($voucher,'id');
            $order_data[] = Order::whereIn('id', $orders_id)->where('status', 'Complete')->first();
        }
        return view('admin.orders.index', compact('order_data'));
    }

    public function orderDetail($voucher){
        $orders = Order::where('vocher_no', $voucher)->get();
        $order_first = Order::where('vocher_no', $voucher)->first();
        return view('admin.orders.detail', compact('orders', 'order_first'));
    }

    public function status(Request $request, $voucher){
       // dd($request);
       Order::where('vocher_no', $voucher)->update(['status' => $request->status]);
       return redirect()->route('backend.orders');
    }
}
