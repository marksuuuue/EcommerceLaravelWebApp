<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Darryldecode\Cart\Facades\CartFacade as Cart;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // Store method
    public function store(Request $request)
    {
        // 1. Validate
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048', // 2MB max
        ]);

        $data = $request->except('image'); // Get all data *except* the image

        // 2. Handle File Upload
        if ($request->hasFile('image')) {
            // Store in 'public/products' folder
            $path = $request->file('image')->store('products', 'public');
            $data['image'] = $path; // Add the path to our data array
        }

        // 3. Create Product
        Product::create($data);

        // 4. Redirect
        return redirect()->route('admin.products.index')
                         ->with('success', 'Product created successfully.');
    }

    // Update method
    public function update(Request $request, Product $product)
    {
        // 1. Validate
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $data = $request->except('image');

        // 2. Handle File Upload
        if ($request->hasFile('image')) {
            // Delete old image if it exists
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            // Store new image
            $path = $request->file('image')->store('products', 'public');
            $data['image'] = $path;
        }

        // 3. Update Product
        $product->update($data);

        // 4. Redirect
        return redirect()->route('admin.products.index')
                         ->with('success', 'Product updated successfully.');
    }

    // Destroy method (for deleting product from cart)
    public function destroy($id)
    {
        // Remove product from cart by its id
        Cart::remove($id);

        return redirect()->route('cart.index')->with('success', 'Product removed from cart.');
    }

    // Clear method (for clearing the entire cart)
    public function clear()
    {
        Cart::clear();

        return redirect()->route('cart.index')->with('success', 'Cart cleared.');
    }

    // Additional index method (for viewing cart contents)
    public function index()
    {
        $cartItems = Cart::getContent();
        $cartTotal = Cart::getTotal();
        $cartCount = Cart::getTotalQuantity();

        return view('cart.index', compact('cartItems', 'cartTotal', 'cartCount'));
    }
}