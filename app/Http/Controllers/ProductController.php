<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\UserActivity;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->get();

        if (request()->expectsJson()) {
            return response()->json($products);
        }

        return view('products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();

        if (request()->expectsJson()) {
            return response()->json($categories);
        }

        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'quantity'    => 'required|integer|min:0',
            'price'       => 'required|numeric|min:0',
            'features'    => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product = Product::create($data);

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Thêm sản phẩm thành công!', 'product' => $product], 201);
        }

        return redirect()->route('products.index')->with('success', 'Thêm sản phẩm thành công!');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();

        if (request()->expectsJson()) {
            return response()->json(['product' => $product, 'categories' => $categories]);
        }

        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'quantity'    => 'required|integer|min:0',
            'price'       => 'required|numeric|min:0',
            'features'    => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Cập nhật sản phẩm thành công!', 'product' => $product]);
        }

        return redirect()->route('products.index')->with('success', 'Cập nhật sản phẩm thành công!');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        if (request()->expectsJson()) {
            return response()->json(['message' => 'Xóa sản phẩm thành công!']);
        }

        return redirect()->route('products.index')->with('success', 'Xóa sản phẩm thành công!');
    }

    public function show(Product $product)
    {
        UserActivity::create([
            'user_id'  => Auth::id(),
            'action'   => 'view_product',
            'page'     => request()->path(),
            'metadata' => json_encode(['product_id' => $product->id]),
        ]);

        if (request()->expectsJson()) {
            return response()->json($product);
        }

        return view('products.show', compact('product'));
    }
}
