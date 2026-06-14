<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Customer;
use App\Models\Table;
use App\Models\MenuItem;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['customer', 'table', 'user']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhereHas('customer', fn($c) => $c->where('full_name', 'like', "%{$search}%"));
            });
        }

        $orders = $query->latest()->paginate(15)->withQueryString();

        $stats = [
            'new' => Order::where('status', 'new')->count(),
            'preparing' => Order::where('status', 'preparing')->count(),
            'ready' => Order::where('status', 'ready')->count(),
            'today_revenue' => Order::whereDate('created_at', today())->where('status', 'delivered')->sum('final_price'),
        ];

        return view('admin.orders.index', compact('orders', 'stats'));
    }

    public function create()
    {
        $customers = Customer::orderBy('full_name')->get();
        $tables = Table::whereIn('status', ['available', 'occupied'])->orderBy('table_number')->get();
        $categories = Category::with(['menuItems' => fn($q) => $q->where('status', 'available')])->get();

        return view('admin.orders.create', compact('customers', 'tables', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'nullable|exists:customers,id',
            'table_id' => 'required|exists:tables,id',
            'items' => 'required|array|min:1',
            'items.*.menu_item_id' => 'required|exists:menu_items,id',
            'items.*.quantity' => 'required|integer|min:1',
            'payment_method' => 'required|in:cash,card,online',
            'discount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        DB::transaction(function () use ($request) {
            $order = Order::create([
                'customer_id' => $request->customer_id,
                'table_id' => $request->table_id,
                'user_id' => Auth::id(),
                'status' => 'new',
                'payment_method' => $request->payment_method,
                'payment_status' => 'pending',
                'discount' => $request->discount ?? 0,
                'notes' => $request->notes,
                'total_price' => 0,
                'tax' => 0,
                'final_price' => 0,
            ]);

            foreach ($request->items as $item) {
                $menuItem = MenuItem::find($item['menu_item_id']);
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_item_id' => $item['menu_item_id'],
                    'quantity' => $item['quantity'],
                    'price' => $menuItem->price,
                    'notes' => $item['notes'] ?? null,
                ]);
            }

            $order->calculateTotal();

            // Update table status
            Table::find($request->table_id)->update(['status' => 'occupied']);
        });

        return redirect()->route('orders.index')->with('success', 'Order created successfully!');
    }

    public function show(Order $order)
    {
        $order->load(['customer', 'table', 'user', 'items.menuItem']);
        return view('admin.orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        $customers = Customer::orderBy('full_name')->get();
        $tables = Table::orderBy('table_number')->get();
        $categories = Category::with(['menuItems' => fn($q) => $q->where('status', 'available')])->get();
        $order->load('items.menuItem');

        return view('admin.orders.edit', compact('order', 'customers', 'tables', 'categories'));
    }

    public function update(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:new,preparing,ready,delivered,cancelled',
            'payment_status' => 'required|in:pending,paid,refunded',
            'notes' => 'nullable|string',
            'discount' => 'nullable|numeric|min:0',
        ]);

        $order->update($request->only('status', 'payment_status', 'notes', 'discount'));
        $order->calculateTotal();

        return redirect()->route('orders.show', $order)->with('success', 'Order updated!');
    }

    public function destroy(Order $order)
    {
        $order->update(['status' => 'cancelled']);
        return redirect()->route('orders.index')->with('success', 'Order cancelled!');
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate(['status' => 'required|in:new,preparing,ready,delivered,cancelled']);
        $order->update(['status' => $request->status]);

        if ($request->status === 'delivered') {
            $order->update(['payment_status' => 'paid']);
        }

        return response()->json(['success' => true, 'status' => $order->status]);
    }

    public function invoice(Order $order)
    {
        $order->load(['customer', 'table', 'items.menuItem', 'user']);
        return view('admin.orders.invoice', compact('order'));
    }
}
