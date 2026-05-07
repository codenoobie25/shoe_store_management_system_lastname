<?php

namespace App\Http\Controllers;

use App\Models\ShoeProduct;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShoeProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('Shoe_Menu_Page', [
            'products' => ShoeProduct::latest()->get(),
            'editingProduct' => null,
            'selectedProduct' => null,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('Shoe_Menu_Page', [
            'products' => ShoeProduct::latest()->get(),
            'editingProduct' => null,
            'selectedProduct' => null,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'brand' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'size' => ['required', 'string', 'max:50'],
            'color' => ['required', 'string', 'max:100'],
            'stock_quantity' => ['required', 'integer', 'min:0'],
            'price' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        ShoeProduct::create($validated);

        return redirect()->route('shoe-products.index')->with('status', 'Shoe product created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(ShoeProduct $shoeProduct): View
    {
        return view('Shoe_Menu_Page', [
            'products' => ShoeProduct::latest()->get(),
            'editingProduct' => null,
            'selectedProduct' => $shoeProduct,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ShoeProduct $shoeProduct): View
    {
        return view('Shoe_Menu_Page', [
            'products' => ShoeProduct::latest()->get(),
            'editingProduct' => $shoeProduct,
            'selectedProduct' => null,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ShoeProduct $shoeProduct): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'brand' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'size' => ['required', 'string', 'max:50'],
            'color' => ['required', 'string', 'max:100'],
            'stock_quantity' => ['required', 'integer', 'min:0'],
            'price' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $shoeProduct->update($validated);

        return redirect()->route('shoe-products.index')->with('status', 'Shoe product updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ShoeProduct $shoeProduct): RedirectResponse
    {
        $shoeProduct->delete();

        return redirect()->route('shoe-products.index')->with('status', 'Shoe product deleted successfully.');
    }
}
