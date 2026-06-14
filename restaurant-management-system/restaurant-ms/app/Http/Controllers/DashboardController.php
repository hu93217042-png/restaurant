<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Reservation;
use App\Models\Table;
use App\Models\MenuItem;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_customers' => Customer::count(),
            'total_reservations_today' => Reservation::whereDate('reservation_date', today())->count(),
            'total_orders_today' => Order::whereDate('created_at', today())->count(),
            'daily_revenue' => Order::whereDate('created_at', today())->where('status', 'delivered')->sum('final_price'),
            'monthly_revenue' => Order::whereMonth('created_at', now()->month)->where('status', 'delivered')->sum('final_price'),
            'active_tables' => Table::where('status', 'occupied')->count(),
            'available_tables' => Table::where('status', 'available')->count(),
            'pending_reservations' => Reservation::where('status', 'pending')->count(),
            'total_employees' => Employee::where('status', 'active')->count(),
        ];

        // Recent orders
        $recentOrders = Order::with(['customer', 'table'])
            ->latest()
            ->limit(8)
            ->get();

        // Today's reservations
        $todayReservations = Reservation::with(['customer', 'table'])
            ->whereDate('reservation_date', today())
            ->orderBy('reservation_time')
            ->limit(8)
            ->get();

        // Popular menu items
        $popularItems = MenuItem::withCount(['orderItems as total_ordered' => function ($q) {
            $q->whereHas('order', fn($o) => $o->where('status', 'delivered'));
        }])
            ->orderByDesc('total_ordered')
            ->limit(5)
            ->get();

        // Revenue last 7 days
        $revenueChart = collect(range(6, 0))->map(function ($day) {
            $date = now()->subDays($day);
            return [
                'date' => $date->format('M d'),
                'revenue' => Order::whereDate('created_at', $date)->where('status', 'delivered')->sum('final_price'),
            ];
        });

        // Orders by status
        $ordersByStatus = Order::select('status', DB::raw('count(*) as count'))
            ->whereMonth('created_at', now()->month)
            ->groupBy('status')
            ->get()
            ->pluck('count', 'status');

        return view('admin.dashboard', compact(
            'stats', 'recentOrders', 'todayReservations',
            'popularItems', 'revenueChart', 'ordersByStatus'
        ));
    }

    public function stats()
    {
        return response()->json([
            'daily_revenue' => Order::whereDate('created_at', today())->where('status', 'delivered')->sum('final_price'),
            'pending_orders' => Order::whereIn('status', ['new', 'preparing'])->count(),
            'active_tables' => Table::where('status', 'occupied')->count(),
            'today_reservations' => Reservation::whereDate('reservation_date', today())->where('status', 'confirmed')->count(),
        ]);
    }
}
