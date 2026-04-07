<?php

namespace App\Http\Controllers;

use App\Models\Food;
use App\Http\Requests\StoreFoodRequest;

class FoodController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $foods = Food::all()->groupBy('category');
        return view('food.index', compact('foods'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('food.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreFoodRequest $request)
    {
        $validated = $request->validated();

        if ($request->hasFile('image_file')) {
            $imagePath = $request->file('image_file')->store('foods', 'public');
            $validated['image'] = '/storage/' . $imagePath;
        } elseif ($request->filled('image_url')) {
            $validated['image'] = $request->image_url;
        }
        
        unset($validated['image_file'], $validated['image_url']);

        Food::create($validated);

        return redirect()->route('foods.index')->with('success', 'Thêm sản phẩm thành công!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Food $food)
    {
        return view('food.show', compact('food'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Food $food)
    {
        return view('food.edit', compact('food'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreFoodRequest $request, Food $food)
    {
        $validated = $request->validated();

        if ($request->hasFile('image_file')) {
            $imagePath = $request->file('image_file')->store('foods', 'public');
            $validated['image'] = '/storage/' . $imagePath;
        } elseif ($request->filled('image_url')) {
            $validated['image'] = $request->image_url;
        }
        
        unset($validated['image_file'], $validated['image_url']);

        $food->update($validated);

        return redirect()->route('foods.show', $food->id)->with('success', 'Sản phẩm đã được cập nhật thành công!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Food $food)
    {
        $food->delete();
        return redirect()->route('foods.index')->with('success', 'Sản phẩm đã được xóa khỏi hệ thống!');
    }
}
