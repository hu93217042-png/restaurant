<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::withCount('menuItems')->get();

        $query = MenuItem::with('category');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $items = $query->latest()->paginate(12)->withQueryString();

        return view('admin.menu.index', compact('items', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.menu.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|max:2048',
            'status' => 'required|in:available,unavailable,seasonal',
            'is_featured' => 'boolean',
            'preparation_time' => 'nullable|integer|min:1',
            'calories' => 'nullable|integer|min:0',
            'allergens' => 'nullable|string|max:500',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('menu', 'public');
        }

        $validated['is_featured'] = $request->boolean('is_featured');

        MenuItem::create($validated);

        return redirect()->route('menu.index')->with('success', 'Menu item created successfully!');
    }

    public function show(MenuItem $menu)
    {
        $menu->load('category');
        return view('admin.menu.show', compact('menu'));
    }

    public function edit(MenuItem $menu)
    {
        $categories = Category::all();
        return view('admin.menu.edit', compact('menu', 'categories'));
    }

    public function update(Request $request, MenuItem $menu)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|max:2048',
            'status' => 'required|in:available,unavailable,seasonal',
            'is_featured' => 'boolean',
            'preparation_time' => 'nullable|integer|min:1',
            'calories' => 'nullable|integer|min:0',
            'allergens' => 'nullable|string|max:500',
        ]);

        if ($request->hasFile('image')) {
            if ($menu->image) {
                Storage::disk('public')->delete($menu->image);
            }
            $validated['image'] = $request->file('image')->store('menu', 'public');
        }

        $validated['is_featured'] = $request->boolean('is_featured');
        $menu->update($validated);

        return redirect()->route('menu.index')->with('success', 'Menu item updated successfully!');
    }

    public function destroy(MenuItem $menu)
    {
        if ($menu->image) {
            Storage::disk('public')->delete($menu->image);
        }
        $menu->delete();
        return redirect()->route('menu.index')->with('success', 'Menu item deleted successfully!');
    }

    public function toggleStatus(MenuItem $menu)
    {
        $menu->status = $menu->status === 'available' ? 'unavailable' : 'available';
        $menu->save();
        return back()->with('success', 'Item status updated!');
    }

    public function getItems(Request $request)
    {
        $items = MenuItem::where('status', 'available')
            ->when($request->category_id, fn($q) => $q->where('category_id', $request->category_id))
            ->when($request->search, fn($q) => $q->where('name', 'like', '%' . $request->search . '%'))
            ->select('id', 'name', 'price', 'image', 'category_id')
            ->get()
            ->map(fn($item) => [...$item->toArray(), 'image_url' => $item->image_url]);

        return response()->json($items);
    }
}
