<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Reservation;
use App\Models\Customer;
use App\Models\MenuItem;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        $today = today();
        $thisMonth = now()->startOfMonth();

        $summary = [
            'daily_revenue' => Order::whereDate('created_at', $today)->where('status', 'delivered')->sum('final_price'),
            'monthly_revenue' => Order::where('created_at', '>=', $thisMonth)->where('status', 'delivered')->sum('final_price'),
            'daily_orders' => Order::whereDate('created_at', $today)->count(),
            'monthly_orders' => Order::where('created_at', '>=', $thisMonth)->count(),
            'new_customers_month' => Customer::where('created_at', '>=', $thisMonth)->count(),
            'total_reservations_month' => Reservation::where('created_at', '>=', $thisMonth)->count(),
        ];

        return view('admin.reports.index', compact('summary'));
    }

    public function sales(Request $request)
    {
        $period = $request->get('period', 'monthly');
        $year = $request->get('year', now()->year);

        $salesData = match ($period) {
            'daily' => $this->getDailySales($request->get('month', now()->month), $year),
            'weekly' => $this->getWeeklySales($year),
            default => $this->getMonthlySales($year),
        };

        $totalRevenue = array_sum(array_column($salesData, 'revenue'));
        $totalOrders = array_sum(array_column($salesData, 'orders'));

        return view('admin.reports.sales', compact('salesData', 'period', 'year', 'totalRevenue', 'totalOrders'));
    }

    public function reservations(Request $request)
    {
        $month = $request->get('month', now()->month);
        $year = $request->get('year', now()->year);

        $reservations = Reservation::with(['customer', 'table'])
            ->whereYear('reservation_date', $year)
            ->whereMonth('reservation_date', $month)
            ->get();

        $byStatus = $reservations->groupBy('status')->map->count();
        $byDay = $reservations->groupBy(fn($r) => $r->reservation_date->format('Y-m-d'))->map->count();

        return view('admin.reports.reservations', compact('reservations', 'byStatus', 'byDay', 'month', 'year'));
    }

    public function customers(Request $request)
    {
        $topCustomers = Customer::withCount('orders')
            ->withSum(['orders as total_spent' => fn($q) => $q->where('status', 'delivered')], 'final_price')
            ->orderByDesc('total_spent')
            ->limit(20)
            ->get();

        $newByMonth = Customer::select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('YEAR(created_at) as year'),
            DB::raw('count(*) as count')
        )
            ->whereYear('created_at', now()->year)
            ->groupBy('year', 'month')
            ->orderBy('month')
            ->get();

        return view('admin.reports.customers', compact('topCustomers', 'newByMonth'));
    }

    public function menu(Request $request)
    {
        $topItems = MenuItem::withCount(['orderItems as total_ordered' => function ($q) {
            $q->whereHas('order', fn($o) => $o->where('status', 'delivered'));
        }])
            ->withSum(['orderItems as total_revenue' => function ($q) {
                $q->whereHas('order', fn($o) => $o->where('status', 'delivered'));
            }], DB::raw('quantity * price'))
            ->orderByDesc('total_ordered')
            ->limit(20)
            ->get();

        return view('admin.reports.menu', compact('topItems'));
    }

    private function getMonthlySales(int $year): array
    {
        $data = [];
        for ($month = 1; $month <= 12; $month++) {
            $orders = Order::whereYear('created_at', $year)
                ->whereMonth('created_at', $month)
                ->where('status', 'delivered');
            $data[] = [
                'label' => date('M', mktime(0, 0, 0, $month, 1)),
                'revenue' => $orders->sum('final_price'),
                'orders' => $orders->count(),
            ];
        }
        return $data;
    }

    private function getDailySales(int $month, int $year): array
    {
        $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);
        $data = [];
        for ($day = 1; $day <= $daysInMonth; $day++) {
            $date = "{$year}-" . str_pad($month, 2, '0', STR_PAD_LEFT) . "-" . str_pad($day, 2, '0', STR_PAD_LEFT);
            $orders = Order::whereDate('created_at', $date)->where('status', 'delivered');
            $data[] = [
                'label' => $day,
                'revenue' => $orders->sum('final_price'),
                'orders' => $orders->count(),
            ];
        }
        return $data;
    }

    private function getWeeklySales(int $year): array
    {
        $data = [];
        for ($week = 1; $week <= 52; $week++) {
            $start = new \DateTime();
            $start->setISODate($year, $week);
            $end = clone $start;
            $end->modify('+6 days');
            $orders = Order::whereBetween('created_at', [$start->format('Y-m-d'), $end->format('Y-m-d')])->where('status', 'delivered');
            $data[] = [
                'label' => 'W' . $week,
                'revenue' => $orders->sum('final_price'),
                'orders' => $orders->count(),
            ];
        }
        return $data;
    }
}
