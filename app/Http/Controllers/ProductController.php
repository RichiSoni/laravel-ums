<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Tag;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['category', 'tags', 'user'])->get();
        return view('product.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        $tags = Tag::all();
        return view('product.create', compact('categories', 'tags'));
    }

    public function store(Request $request)
    {
        $userId = auth()->id();
        $validated = $request->validate([
                        'name' => 'required|string|max:255',
                        'price' => 'required|numeric|min:0',
                        'category_id' => 'required|exists:categories,id',
                        'tags' => 'nullable|array',
                        'tags.*' => 'exists:tags,id',
                    ]);
        $validated['user_id'] = auth()->id();
        $product = Product::create($validated);
        if ($request->has('tags')) {
            $product->tags()->sync($request->tags);
        }

        return redirect()->route('products.index')->with('success', 'Product created!');
    }

    public function edit(Product $product)
    {
        $this->authorize('update', $product);
        $product->load('tags');

        $categories = Category::all();
        $tags = Tag::all();
        return view('product.edit', compact('product', 'categories', 'tags'));
    }

    public function update(Request $request, Product $product)
    {
        $this->authorize('update', $product);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
        ]);

        $product->update($validated);

        $product->tags()->sync($request->tags ?? []);

        return redirect()->route('products.index')->with('success', 'Product updated!');
    }

    public function destroy(Product $product)
    {
        $this->authorize('delete', $product);
        $product->tags()->detach();
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Product deleted!');
    }
}
