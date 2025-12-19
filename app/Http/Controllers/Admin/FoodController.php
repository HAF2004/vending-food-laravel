<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Food;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FoodController extends Controller
{
    /**
     * Display a listing of foods
     */
    public function index()
    {
        $foods = Food::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.foods.index', compact('foods'));
    }

    /**
     * Show the form for creating a new food
     */
    public function create()
    {
        return view('admin.foods.create');
    }

    /**
     * Store a newly created food
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'price' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('foods', 'public');
            $validated['image'] = 'storage/' . $path;
        }

        $validated['is_active'] = $request->boolean('is_active', true);

        Food::create($validated);

        return redirect()->route('admin.foods.index')
            ->with('success', 'Makanan berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified food
     */
    public function edit(Food $food)
    {
        return view('admin.foods.edit', compact('food'));
    }

    /**
     * Update the specified food
     */
    public function update(Request $request, Food $food)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'price' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($food->image && Storage::disk('public')->exists(str_replace('storage/', '', $food->image))) {
                Storage::disk('public')->delete(str_replace('storage/', '', $food->image));
            }
            $path = $request->file('image')->store('foods', 'public');
            $validated['image'] = 'storage/' . $path;
        }

        $validated['is_active'] = $request->boolean('is_active', true);

        $food->update($validated);

        return redirect()->route('admin.foods.index')
            ->with('success', 'Makanan berhasil diperbarui.');
    }

    /**
     * Remove the specified food
     */
    public function destroy(Food $food)
    {
        // Delete image if exists
        if ($food->image && Storage::disk('public')->exists(str_replace('storage/', '', $food->image))) {
            Storage::disk('public')->delete(str_replace('storage/', '', $food->image));
        }

        $food->delete();

        return redirect()->route('admin.foods.index')
            ->with('success', 'Makanan berhasil dihapus.');
    }
}
