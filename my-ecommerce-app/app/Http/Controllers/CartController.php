<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Darryldecode\Cart\Facades\Cart; // Import the cart facade

class CartController extends Controller
{
    // Add product to the cart
    public function store(Request $request)
    {
        // Find the product by its ID
        $product = Product::findOrFail($request->input('product_id'));

        // Get the quantity from the form, default to 1
        $quantity = $request->input('quantity', 1);

        // Check if there is enough stock
        if ($product->stock < $quantity) {
            return redirect()->back()->with('error', 'Not enough stock available!');
        }

        // Add the product to the cart
        Cart::add(
            $product->id,
            $product->name,
            $quantity,
            $product->price,
            ['image' => 'default.jpg'] // You can add a dynamic image here
        );

        // Redirect back to the shop page with a success message
        return redirect()->route('shop.index')->with('success', 'Product added to cart!');
    }

    // View the cart
    public function index()
    {
        return view('cart.index');
    }

    // Remove item from cart
    public function destroy($rowId)
    {
        Cart::remove($rowId);

        return redirect()->route('cart.index')->with('success', 'Product removed from cart.');
    }

    // Clear the cart
    public function clear()
    {
        Cart::destroy();

        return redirect()->route('cart.index')->with('success', 'Cart cleared.');
    }
}