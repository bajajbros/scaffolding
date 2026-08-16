<?php

namespace App\Http\Controllers;

use App\Models\StockItem;
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function index(Request $request)
    {
        $query = StockItem::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('title', 'like', "%{$search}%")
                  ->orWhere('item_id', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
        }

        if ($request->filled('category') && $request->category !== 'all') {
            $query->where('category', $request->category);
        }

        $items = $query->orderBy('created_at', 'desc')->paginate(10);
        $categories = StockItem::distinct()->pluck('category');

        return view('inventory.index', compact('items', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string',
            'size' => 'nullable|string',
            'quantity' => 'required|integer|min:0',
            'rate' => 'required|numeric|min:0',
            'sale_rate' => 'required|numeric|min:0',
            'weight' => 'required|numeric|min:0',
        ]);

        $nextId = 'STK-' . str_pad(StockItem::count() + 1, 3, '0', STR_PAD_LEFT);
        $validated['item_id'] = $nextId;
        $validated['available'] = $validated['quantity'];
        $validated['dispatch'] = 0;
        $validated['value'] = $validated['quantity'] * $validated['sale_rate'];

        StockItem::create($validated);

        return redirect()->route('inventory.index')->with('success', 'Stock item added successfully!');
    }

    public function update(Request $request, StockItem $stockItem)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string',
            'size' => 'nullable|string',
            'quantity' => 'required|integer|min:0',
            'rate' => 'required|numeric|min:0',
            'sale_rate' => 'required|numeric|min:0',
            'weight' => 'required|numeric|min:0',
        ]);

        $validated['available'] = max(0, $validated['quantity'] - $stockItem->dispatch);
        $validated['value'] = $validated['quantity'] * $validated['sale_rate'];

        $stockItem->update($validated);

        return redirect()->route('inventory.index')->with('success', 'Stock item updated successfully!');
    }

    public function destroy(StockItem $stockItem)
    {
        $stockItem->delete();
        return redirect()->route('inventory.index')->with('success', 'Stock item deleted successfully!');
    }
}
