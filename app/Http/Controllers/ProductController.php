<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    $products = Product::select(
            'id',
            'category_id',
            'name',
            'price',
            'stock'
        )
        ->with('category')
        ->paginate(10);

    return view('products.index', compact('products'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
{
    $categories = Category::all();

    return view('products.create', compact('categories'));
}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    Product::create([

        'category_id' => $request->category_id,
        'name' => $request->name,
        'price' => $request->price,
        'stock' => $request->stock,

    ]);

    Cache::forget('products');

    return redirect()
            ->route('products.index')
            ->with('success','Product berhasil ditambahkan.');
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
{
    $product = Product::findOrFail($id);

    $categories = Category::all();

    return view(
        'products.edit',
        compact('product','categories')
    );
}

    /**
     * Update the specified resource.
     */
    public function update(Request $request, string $id)
{
    $product = Product::findOrFail($id);

    $product->update([
        'category_id' => $request->category_id,
        'name' => $request->name,
        'price' => $request->price,
        'stock' => $request->stock
    ]);

    Cache::forget('products');

    return redirect()->route('products.index');
}

    /**
     * Remove the specified resource.
     */
    public function destroy(string $id)
{
    $product = Product::findOrFail($id);

    $product->delete();

    Cache::forget('products');

    return redirect()
            ->route('products.index')
            ->with('success', 'Product berhasil dihapus.');
}
}