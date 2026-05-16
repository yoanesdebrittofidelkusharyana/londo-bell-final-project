<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

class ItemController extends Controller
{
    // [Role: User] Menampilkan semua barang untuk dibeli (Katalog)
    public function index()
    {
        $items = Item::with('category')->get();
        return view('user.items', compact('items')); // Mengarah ke file HTML user
    }

    // [Role: Admin] Menampilkan tabel barang untuk CRUD
    public function adminIndex()
    {
        $items = Item::with('category')->get();
        $categories = Category::all();
        return view('admin.items', compact('items', 'categories')); // Mengarah ke file HTML admin
    }

    // [Role: Admin] Memproses penambahan barang (Create)
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id', // Kategori Barang
            'name' => 'required|string|min:5|max:80', // Minimal 5 huruf, maksimal 80 huruf
            'price' => 'required|integer', // Harga Barang required integer
            'stock' => 'required|integer', // Jumlah Barang harus angka
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048' // Foto Barang
        ]);

        $imagePath = $request->file('image')->store('items', 'public');

        Item::create([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'price' => $request->price,
            'stock' => $request->stock,
            'image' => $imagePath
        ]);

        return back()->with('success', 'Barang berhasil ditambahkan!');
    }

    // [Role: Admin] Memproses update barang (Update)
    public function update(Request $request, $id)
    {
        $item = Item::findOrFail($id);

        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|min:5|max:80',
            'price' => 'required|integer',
            'stock' => 'required|integer',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($item->image);
            $item->image = $request->file('image')->store('items', 'public');
        }

        $item->update([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'price' => $request->price,
            'stock' => $request->stock,
        ]);

        return back()->with('success', 'Barang berhasil diupdate!');
    }

    // [Role: Admin] Memproses hapus barang (Delete)
    public function destroy($id)
    {
        $item = Item::findOrFail($id);
        Storage::disk('public')->delete($item->image);
        $item->delete();

        return back()->with('success', 'Barang berhasil dihapus!');
    }
}