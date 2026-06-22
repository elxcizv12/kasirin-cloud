<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Category;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index()
    {
        return view('item.index', [
            'items' => Item::latest()->get(),
            'categories' => Category::latest()->get()
        ]);
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $validateData = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        Item::create($validateData);
        return back()->with('success', 'Item berhasil ditambahkan');
    }

    public function show(Item $item)
    {
        //
    }

    public function edit($id)
    {
        return view('item.edit', [
            'item' => Item::findOrFail($id),
            'categories' => Category::latest()->get()
        ]);
    }

    public function update(Request $request, $id)
    {
        $validateData = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        Item::findOrFail($id)->update($validateData);
        return redirect('/item')->with('success', 'Item berhasil diperbarui');
    }

    public function destroy($id)
    {
        $item = Item::findOrFail($id);

        // Cek apakah item ada di cart
        if ($item->cart) {
            return back()->with('error', 'Item tidak dapat dihapus karena masih ada di keranjang');
        }

        $item->delete();
        return back()->with('success', 'Item berhasil dihapus');
    }
}
