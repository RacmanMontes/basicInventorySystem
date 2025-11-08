<?php
namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // 🧾 Show all products
    public function index()
    {
        $products = Product::all();

        foreach ($products as $product) {
            $product->is_low = $product->quantity <= 10; 
        }

        return view('products.index', compact('products'));
    }

    
    public function create()
    {
        return view('products.create');
    }

    // ✅ Store new product
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
        ]);

        Product::create($request->all());

        return redirect()->route('products.index')->with('success', 'Product added successfully!');
    }
    // 🔼 Add stock (increase quantity)
public function addStock(Product $product)
{
    $product->increment('quantity', 1);
    return redirect()->route('products.index')->with('success', '1 unit added to ' . $product->name . '!');
}


    // 🧾 Dispense product (reduce stock)
public function dispense(Product $product)
{
    if ($product->quantity > 0) {
        $product->decrement('quantity', 1);
        return redirect()->route('products.index')->with('success', 'Product dispensed successfully!');
    } else {
        return redirect()->route('products.index')->with('error', 'Cannot dispense. Product out of stock!');
    }
}


    // ✏️ Show edit form
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    // 👁️ View a single product
public function show(Product $product)
{
    return view('products.show', compact('product'));
}


    // ✏️ Update product
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
        ]);

        $product->update($request->all());

        return redirect()->route('products.index')->with('success', 'Product updated successfully!');
    }

    // ❌ Delete product
    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Product deleted successfully!');
    }
}
