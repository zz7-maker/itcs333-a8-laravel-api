<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{

    public function index()
    {
        return response()->json(['data' => Item::all()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate(['name' => 'required|string|max:255', 'price' => 'required|numeric|min:0', 'stock' => 'sometimes|integer|min:0']);
        return response()->json(['data' => Item::create($validated)->refresh()], 201);
    }

    public function show(string $id)
    {
        return response()->json(['data' => Item::findOrFail($id)]);
    }

    public function update(Request $request, string $id)
    {
        $item = Item::findOrFail($id);
        $validated = $request->validate(['name' => 'required|string|max:255', 'price' => 'required|numeric|min:0', 'stock' => 'sometimes|integer|min:0']);
        $item->update($validated);
        return response()->json(['data' => $item]);
    }

    public function destroy(string $id)
    {
        Item::findOrFail($id)->delete();
        return response()->json(['message' => 'Item deleted']);
    }
}
