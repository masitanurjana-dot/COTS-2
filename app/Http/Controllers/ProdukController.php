<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;

class ProdukController extends Controller
{
    public function index()
    {
        return view('produk.index', ['data' => Produk::all()]);
    }

     public function create()
    {
        return view('produk.create');
    }

    public function store(Request $req)
    {
        $validated = $req->validate([
            'name' => 'required',
            'price' => 'required', 
            'stock' => 'required',
            'description' => ''
        ]);

        Produk::create($validated);
        return redirect()->route('produk.index');
    }

    public function edit(Produk $produk)
    {
        return view('produk.edit', compact('produk'));
    }

    public function update(Request $req, Produk $produk)
    {
        $validated = $req->validate([
            'name' => 'required',
            'price' => 'required', 
            'stock' => 'required',
            'description' => ''
        ]);

        $produk->update($validated);
        return redirect()->route('produk.index');
    }

    public function destroy(Produk $produk)
    {
        $produk->delete();
        return redirect()->route('produk.index');
    }
    

}
