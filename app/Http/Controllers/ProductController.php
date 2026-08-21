<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::latest()->paginate(10);
        return view('products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('products.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductRequest $request)
    {
        $product = Product::create($request->validated());
        return redirect()->route('products.index')
            ->with('success', 'Product created successfully.')
            ->with('new_product_ids', [$product->id]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductRequest $request, Product $product)
    {
        $product->update($request->validated());
        return redirect()->route('products.index')->with('success', 'Product updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Product deleted successfully.');
    }

    /**
     * Sync products from Fakestore API.
     */
    public function sync()
    {
        try {
            $response = \Illuminate\Support\Facades\Http::get('https://fakestoreapi.com/products');
            if ($response->successful()) {
                $products = $response->json();
                $newIds = [];
                foreach ($products as $item) {
                    $product = Product::updateOrCreate(
                        ['name' => $item['title']],
                        [
                            'price' => $item['price'],
                            'description' => $item['description'],
                            'stock' => 100, // Default stock as it's not provided by Fakestore
                        ]
                    );
                    $newIds[] = $product->id;
                }
                return redirect()->route('products.index')
                    ->with('success', 'Products synced successfully.')
                    ->with('new_product_ids', $newIds);
            }
            return redirect()->route('products.index')->with('error', 'Failed to fetch data from Fakestore API.');
        } catch (\Exception $e) {
            return redirect()->route('products.index')->with('error', 'An error occurred during sync.');
        }
    }
}
