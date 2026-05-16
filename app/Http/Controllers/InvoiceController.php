<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\Invoice;
use Illuminate\Support\Facades\Auth;

class InvoiceController extends Controller
{
    // Memproses pembelian
    public function store(Request $request, $id)
    {
        $item = Item::findOrFail($id);

        if ($item->stock <= 0) {
            return back()->with('error', 'Barang sudah habis, silakan tunggu hingga barang di-restock ulang');
        }

        $request->validate([
            'quantity' => 'required|integer|min:1|max:'.$item->stock,
            'shipping_address' => 'required|string|min:10|max:100',
            'postal_code' => 'required|string|size:5'
        ]);

        $subtotal = $item->price * $request->quantity;
        $invoiceNumber = 'INV-' . time() . '-' . Auth::id();

        // Simpan data faktur berserta ID barangnya
        $invoice = Invoice::create([
            'user_id' => Auth::id(),
            'item_id' => $item->id,
            'quantity' => $request->quantity,
            'invoice_number' => $invoiceNumber,
            'shipping_address' => $request->shipping_address,
            'postal_code' => $request->postal_code,
            'total_price' => $subtotal 
        ]);

        $item->decrement('stock', $request->quantity);

        // Redirect ke halaman spesifik cetak faktur
        return redirect('/invoice/'.$invoice->id)->with('success', 'Faktur berhasil dicetak!');
    }

    // Menampilkan Halaman Cetak Faktur
    public function show($id)
    {
        // Ambil data faktur beserta relasi barang dan kategorinya
        $invoice = Invoice::with('item.category')->findOrFail($id);

        // Pastikan user hanya bisa melihat fakturnya sendiri
        if ($invoice->user_id !== Auth::id()) {
            return redirect('/items')->with('error', 'Akses ditolak.');
        }

        return view('user.invoice', compact('invoice'));
    }
}