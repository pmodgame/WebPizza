<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\car;
use App\Models\PMOD;
use Illuminate\Support\Facades\Storage;

class CarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cars = car::with('manufacturer')->get();
        return view('car.index', compact('cars'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $mfs = PMOD::all();
        return view('car.create', compact('mfs'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'make'     => 'required',
            'model'    => 'required',
            'produced_on' => 'required|date',
            'mf_id'    => 'required|exists:mfs,id',
            'image'    => 'nullable|image|max:2048',
            'image_url'=> 'nullable|url',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('cars', 'public');
        } elseif ($request->filled('image_url')) {
            $imagePath = $request->image_url;
        }

        car::create([
            'make' => $request->make,
            'model' => $request->model,
            'produced_on' => $request->produced_on,
            'mf_id' => $request->mf_id,
            'image' => $imagePath,
        ]);

        return redirect()->route('car.index')->with('success', 'Thêm xe thành công');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $car = car::with('manufacturer')->findOrFail($id);
        return view('car.show', compact('car'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $car = car::findOrFail($id);
        $mfs = PMOD::all();

        return view('car.edit', compact('car', 'mfs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'make'     => 'required',
            'model'    => 'required',
            'produced_on' => 'required|date',
            'mf_id'    => 'required|exists:mfs,id',
            'image'    => 'nullable|image|max:2048',
            'image_url'=> 'nullable|url',
        ]);

        $car = car::findOrFail($id);
        
        $imagePath = $car->image;
        if ($request->hasFile('image')) {
            if ($car->image && !filter_var($car->image, FILTER_VALIDATE_URL)) {
                Storage::disk('public')->delete($car->image);
            }
            $imagePath = $request->file('image')->store('cars', 'public');
        } elseif ($request->filled('image_url')) {
            if ($car->image && !filter_var($car->image, FILTER_VALIDATE_URL)) {
                Storage::disk('public')->delete($car->image);
            }
            $imagePath = $request->image_url;
        }

        $car->update([
            'make' => $request->make,
            'model' => $request->model,
            'produced_on' => $request->produced_on,
            'mf_id' => $request->mf_id,
            'image' => $imagePath,
        ]);

        return redirect()->route('car.index')->with('success', 'Cập nhật thành công');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $car = car::findOrFail($id);
        $car->delete();

        return redirect()->route('car.index')->with('success', 'Xóa thành công');
    }

    /**
     * Store a newly created manufacturer via AJAX.
     */
    public function storeMf(Request $request)
    {
        $request->validate([
            'mf_name' => 'required|string|max:255|unique:mfs,mf_name',
        ]);

        $mf = PMOD::create([
            'mf_name' => $request->mf_name,
        ]);

        return response()->json([
            'success' => true,
            'mf' => $mf
        ]);
    }
}