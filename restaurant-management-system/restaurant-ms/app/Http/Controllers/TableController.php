<?php

namespace App\Http\Controllers;

use App\Models\Table;
use Illuminate\Http\Request;

class TableController extends Controller
{
    public function index()
    {
        $tables = Table::withCount(['reservations' => function ($q) {
            $q->whereIn('status', ['pending', 'confirmed']);
        }, 'orders' => function ($q) {
            $q->whereIn('status', ['new', 'preparing', 'ready']);
        }])->orderBy('table_number')->get();

        $stats = [
            'available' => $tables->where('status', 'available')->count(),
            'reserved' => $tables->where('status', 'reserved')->count(),
            'occupied' => $tables->where('status', 'occupied')->count(),
            'total' => $tables->count(),
        ];

        return view('admin.tables.index', compact('tables', 'stats'));
    }

    public function create()
    {
        return view('admin.tables.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'table_number' => 'required|string|unique:tables,table_number',
            'capacity' => 'required|integer|min:1|max:20',
            'location' => 'nullable|string|max:100',
            'notes' => 'nullable|string|max:500',
        ]);

        $validated['status'] = 'available';
        Table::create($validated);

        return redirect()->route('tables.index')->with('success', 'Table added successfully!');
    }

    public function show(Table $table)
    {
        $table->load(['reservations.customer', 'orders.customer']);
        return view('admin.tables.show', compact('table'));
    }

    public function edit(Table $table)
    {
        return view('admin.tables.edit', compact('table'));
    }

    public function update(Request $request, Table $table)
    {
        $validated = $request->validate([
            'table_number' => 'required|string|unique:tables,table_number,' . $table->id,
            'capacity' => 'required|integer|min:1|max:20',
            'location' => 'nullable|string|max:100',
            'notes' => 'nullable|string|max:500',
            'status' => 'required|in:available,reserved,occupied,maintenance',
        ]);

        $table->update($validated);
        return redirect()->route('tables.index')->with('success', 'Table updated successfully!');
    }

    public function destroy(Table $table)
    {
        $table->delete();
        return redirect()->route('tables.index')->with('success', 'Table deleted successfully!');
    }

    public function updateStatus(Request $request, Table $table)
    {
        $request->validate(['status' => 'required|in:available,reserved,occupied,maintenance']);
        $table->update(['status' => $request->status]);
        return response()->json(['success' => true, 'status' => $table->status]);
    }

    public function available()
    {
        $tables = Table::where('status', 'available')
            ->orderBy('table_number')
            ->get(['id', 'table_number', 'capacity', 'location']);
        return response()->json($tables);
    }
}
