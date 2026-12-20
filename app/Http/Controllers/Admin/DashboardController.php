<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Item;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index(){
        $totalOrders = 0;
        $pendingOrders = 0;
        $completedOrders = 0;
        $totalRevenue = 0;
        $recentOrders = collect();

        if (Schema::hasTable('orders')) {
            $orders = Order::with(['user', 'payment'])->latest()->get();
            $grouped = $orders->groupBy('vocher_no');

            $orderSummaries = $grouped->map(function ($items, $voucher) {
                $first = $items->first();
                return (object) [
                    'vocher_no' => $voucher,
                    'user_name' => $first && $first->user ? $first->user->name : 'Unknown',
                    'payment_name' => $first && $first->payment ? $first->payment->name : '-',
                    'payment_logo' => $first && $first->payment ? $first->payment->logo : null,
                    'status' => $first ? $first->status : 'Pending',
                    'created_at' => $first ? $first->created_at : null,
                    'total' => $items->sum('total'),
                    'items_count' => $items->count(),
                ];
            })->values();

            $totalOrders = $orderSummaries->count();
            $pendingOrders = $orderSummaries->where('status', 'Pending')->count();
            $completedOrders = $orderSummaries->where('status', 'Complete')->count();
            $totalRevenue = Order::sum('total');
            $recentOrders = $orderSummaries->take(5);
        }

        $totalItems = Schema::hasTable('items') ? Item::count() : 0;
        $totalCategories = Schema::hasTable('categories') ? Category::count() : 0;
        $totalUsers = Schema::hasTable('users') ? User::count() : 0;
        $totalPayments = Schema::hasTable('payments') ? Payment::count() : 0;
        $lowStockItems = Schema::hasTable('items')
            ? Item::where('in_stock', '<=', 5)->orderBy('in_stock', 'asc')->take(5)->get()
            : collect();

        return view('admin.dashboard', compact(
            'totalOrders',
            'pendingOrders',
            'completedOrders',
            'totalRevenue',
            'totalItems',
            'totalCategories',
            'totalUsers',
            'totalPayments',
            'recentOrders',
            'lowStockItems'
        ));
    }
}
