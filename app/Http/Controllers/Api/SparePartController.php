<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SparePart;
use Illuminate\Http\Request;

class SparePartController extends Controller
{
    public function index()
    {
        return response()->json(
            SparePart::latest()->get()
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:100|unique:spare_parts,code',
            'name' => 'required|string|max:255',
            'unit' => 'required|string|max:50',
            'minimum_stock' => 'required|integer|min:0',
        ]);

        $sparePart = SparePart::create($validated);

        return response()->json([
            'message' => 'Spare part created successfully',
            'data' => $sparePart,
        ], 201);
    }

    public function show(SparePart $sparePart)
    {
        return response()->json($sparePart);
    }

    public function update(Request $request, SparePart $sparePart)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:100|unique:spare_parts,code,' . $sparePart->id,
            'name' => 'required|string|max:255',
            'unit' => 'required|string|max:50',
            'minimum_stock' => 'required|integer|min:0',
        ]);

        $sparePart->update($validated);

        return response()->json([
            'message' => 'Spare part updated successfully',
            'data' => $sparePart,
        ]);
    }

    public function destroy(SparePart $sparePart)
    {
        $sparePart->delete();

        return response()->json([
            'message' => 'Spare part deleted successfully',
        ]);
    }
}