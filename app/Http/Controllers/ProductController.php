<?php

namespace App\Http\Controllers;

use App\Models\Product;   // ✅ import model (BENAR)
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();

        return view('products.index', [
            'products'    => $products,
            'totalProduk' => $products->count(),
            'totalStock'  => $products->sum('stock'),
        ]);
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required',
            'category' => 'nullable|string',
            'price'    => 'required|numeric',
            'stock'    => 'required|numeric',
        ]);

        Product::create($data);

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil ditambahkan');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'name'     => 'required',
            'category' => 'nullable|string',
            'price'    => 'required|numeric',
            'stock'    => 'required|numeric',
        ]);

        Product::findOrFail($id)->update($data);

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil diperbarui');
    }

    public function destroy($id)
    {
        Product::findOrFail($id)->delete();

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil dihapus');
    }
}
