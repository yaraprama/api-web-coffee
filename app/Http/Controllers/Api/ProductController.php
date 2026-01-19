<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        // 1. Ambil kata kunci 'search' dari query parameter di URL
        $search = $request->query('search');

        // 2. Gunakan query builder dengan kondisi 'when'
        // Jika ada variabel $search, maka filter berdasarkan nama atau kategori
        $products = Product::when($search, function ($query, $search) {
            return $query->where('name', 'like', '%' . $search . '%')
                         ->orWhere('category', 'like', '%' . $search . '%')
                         ->orWhere('description', 'like', '%' . $search . '%');
        })
        ->orderBy('created_at', 'desc')
        ->get();

        return response()->json($products);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string',
            'description' => 'required|string',
            'price'       => 'required|numeric',
            'stock'       => 'required|integer',
            'category'    => 'required|string',
            'image'       => 'nullable', 
        ]);

        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/product'), $imageName);
            $data['image'] = $imageName;
        }

        return response()->json(Product::create($data), 201);
    }

    public function show(Product $product)
    {
        return response()->json($product);
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name'        => 'sometimes|string',
            'description' => 'sometimes|string',
            'price'       => 'sometimes|numeric',
            'stock'       => 'sometimes|integer',
            'category'    => 'sometimes|string',
            'image'       => 'nullable', 
        ]);

        if ($request->hasFile('image')) {
            if ($product->image && file_exists(public_path('uploads/product/' . $product->image))) {
                @unlink(public_path('uploads/product/' . $product->image));
            }
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/product'), $imageName);
            $data['image'] = $imageName;
        }

        $product->update($data);
        return response()->json($product);
    }

    public function destroy(Product $product)
    {
        if ($product->image && file_exists(public_path('uploads/product/' . $product->image))) {
            @unlink(public_path('uploads/product/' . $product->image));
        }
        $product->delete();
        return response()->json(['message' => 'Product deleted']);
    }
}