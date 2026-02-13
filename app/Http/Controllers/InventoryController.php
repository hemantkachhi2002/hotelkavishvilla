<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index()
    {
        $inventories = Inventory::all();
        $grandTotal = $inventories->sum('total');
        return view('admin.inventory.index', compact('inventories', 'grandTotal'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'worker' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1',
            'unit_price' => 'required|numeric|min:1',
        ]);

        $validated['total'] = $validated['quantity'] * $validated['unit_price'];
        Inventory::create($validated);

        return redirect()->route('admin.inventory.index')->with('success', 'Item added successfully!');
    }

    public function destroy($id)
    {
        $item = Inventory::findOrFail($id);
        $item->delete();
        return redirect()->route('admin.inventory.index')->with('success', 'Item deleted successfully!');
    }

    public function generateBill()
    {
        $inventories = Inventory::all();
        $grandTotal = $inventories->sum('total');
        return view('admin.inventory.bill', compact('inventories', 'grandTotal'));
    }
}
