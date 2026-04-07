<?php

namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
{
    // Načteme produkty i s jejich kategoriemi
    $products = Product::with('categoryRel')->get();

    return view('products.index', compact('products'));
}

    public function create()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

  public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'category' => 'required',
            'description' => 'required|string',
        ]);

        $validated['is_available'] = $request->has('is_available');

        \App\Models\Product::create($validated);

        return redirect()->route('products.index')->with('success', 'Produkt byl úspěšně uložen!');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        // Načteme i kategorie, abychom je mohli v editaci vybrat z dropdownu
        $categories = \App\Models\Category::all(); 
        
        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        
        // Validace dat
        $validated = $request->validate([
            'name' => 'required|max:255',
            'price' => 'required|numeric',
            'category' => 'required|exists:categories,id',
            'description' => 'nullable',
            'is_available' => 'boolean'
        ]);

        // Ošetření checkboxu (pokud není zaškrtnut, v requestu chybí)
        $validated['is_available'] = $request->has('is_available');

        $product->update($validated);

        return redirect()->route('product.index')->with('success', 'Produkt byl úspěšně aktualizován!');
    }
}
