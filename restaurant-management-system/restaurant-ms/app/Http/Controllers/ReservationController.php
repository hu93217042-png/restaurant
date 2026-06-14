<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Customer;
use App\Models\Table;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservationController extends Controller
{
    public function index(Request $request)
    {
        $query = Reservation::with(['customer', 'table']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('date')) {
            $query->whereDate('reservation_date', $request->date);
        } else {
            // Default to today and future
            $query->whereDate('reservation_date', '>=', today());
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('customer', fn($q) => $q->where('full_name', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%"));
        }

        $reservations = $query->orderBy('reservation_date')->orderBy('reservation_time')->paginate(15)->withQueryString();

        $stats = [
            'pending' => Reservation::where('status', 'pending')->count(),
            'confirmed' => Reservation::where('status', 'confirmed')->count(),
            'today' => Reservation::whereDate('reservation_date', today())->count(),
        ];

        return view('admin.reservations.index', compact('reservations', 'stats'));
    }

    public function create()
    {
        $customers = Customer::orderBy('full_name')->get();
        $tables = Table::where('status', 'available')->orderBy('table_number')->get();
        return view('admin.reservations.create', compact('customers', 'tables'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'table_id' => 'required|exists:tables,id',
            'reservation_date' => 'required|date|after_or_equal:today',
            'reservation_time' => 'required',
            'party_size' => 'required|integer|min:1',
            'special_requests' => 'nullable|string|max:500',
        ]);

        $validated['status'] = 'pending';
        Reservation::create($validated);

        return redirect()->route('reservations.index')->with('success', 'Reservation created successfully!');
    }

    public function show(Reservation $reservation)
    {
        $reservation->load(['customer', 'table', 'confirmedBy']);
        return view('admin.reservations.show', compact('reservation'));
    }

    public function edit(Reservation $reservation)
    {
        $customers = Customer::orderBy('full_name')->get();
        $tables = Table::orderBy('table_number')->get();
        return view('admin.reservations.edit', compact('reservation', 'customers', 'tables'));
    }

    public function update(Request $request, Reservation $reservation)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'table_id' => 'required|exists:tables,id',
            'reservation_date' => 'required|date',
            'reservation_time' => 'required',
            'party_size' => 'required|integer|min:1',
            'status' => 'required|in:pending,confirmed,completed,cancelled,no_show',
            'special_requests' => 'nullable|string|max:500',
        ]);

        $reservation->update($validated);
        return redirect()->route('reservations.show', $reservation)->with('success', 'Reservation updated!');
    }

    public function destroy(Reservation $reservation)
    {
        $reservation->update(['status' => 'cancelled']);
        return redirect()->route('reservations.index')->with('success', 'Reservation cancelled!');
    }

    public function updateStatus(Request $request, Reservation $reservation)
    {
        $request->validate(['status' => 'required|in:pending,confirmed,completed,cancelled,no_show']);

        $data = ['status' => $request->status];
        if ($request->status === 'confirmed') {
            $data['confirmed_by'] = Auth::id();
        }

        $reservation->update($data);
        return back()->with('success', 'Reservation status updated!');
    }
}
