<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(['data' => Item::all()]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'nullable|integer|min:0',
        ]);

        $item = Item::create($validated);

        return response()->json($item, 201);
    }

    public function show(string $id): JsonResponse
    {
        $item = Item::find($id);
        if (!$item) {
            return response()->json(['message' => 'Not found'], 404);
        }
        return response()->json($item);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $item = Item::find($id);
        if (!$item) {
            return response()->json(['message' => 'Not found'], 404);
        }

        $validated = $request->validate([
            'name'  => 'sometimes|required|string|max:255',
            'price' => 'sometimes|required|numeric|min:0',
            'stock' => 'sometimes|nullable|integer|min:0',
        ]);

        $item->update($validated);

        return response()->json($item);
    }

    public function destroy(string $id): JsonResponse
    {
        $item = Item::find($id);
        if (!$item) {
            return response()->json(['message' => 'Not found'], 404);
        }
        $item->delete();

        return response()->json(['message' => 'Deleted'], 200);
    }
}