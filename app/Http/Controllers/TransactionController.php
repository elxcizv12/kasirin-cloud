<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Cart;
use App\Models\Item;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index()
    {
        return view('transaction.index', [
            'items' => Item::doesntHave('cart')->where('stock', '>', 0)->get(),
            'carts' => Item::has('cart')->get()->sortByDesc('cart.created_at')
        ]);
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $item = Item::findOrFail($request->item_id);

        // Cek stok
        if ($item->stock < $request->quantity) {
            return back()->with('error', 'Stok tidak mencukupi. Stok tersedia: ' . $item->stock);
        }

        // Cek apakah item sudah ada di cart
        if ($item->cart) {
            return back()->with('error', 'Item sudah ada di keranjang');
        }

        Cart::create([
            'item_id' => $request->item_id,
            'quantity' => $request->quantity,
        ]);

        return back()->with('success', 'Item berhasil ditambahkan ke keranjang');
    }

    public function show($id)
    {
        $transaction = Transaction::with('user', 'transaction_detail')->findOrFail($id);

        return view('transaction.detail', [
            'transaction' => $transaction,
            'details' => TransactionDetail::where('transaction_id', $id)->get(),
        ]);
    }

    public function edit(Transaction $transaction)
    {
        //
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
            'stock' => 'required|integer|min:0',
        ]);

        $cart = Cart::findOrFail($id);

        if ($request->quantity > $request->stock + $cart->quantity) {
            return back()->with('error', 'Quantity tidak boleh melebihi stok');
        }

        if ($request->quantity <= 0) {
            return back()->with('error', 'Quantity harus lebih dari 0');
        }

        $cart->update(['quantity' => $request->quantity]);
        return back()->with('success', 'Quantity berhasil diperbarui');
    }

    public function destroy($id)
    {
        Cart::destroy($id);
        return back()->with('success', 'Item berhasil dihapus dari keranjang');
    }

    public function destroy2($id)
    {
        Transaction::findOrFail($id)->delete();
        return back()->with('success', 'Transaksi berhasil dihapus');
    }

    public function history_transaction()
    {
        $transactionQris = Transaction::where('metode', 'QRIS')->sum('total');
        $transactionCash = Transaction::where('metode', 'CASH')->sum('total');

        return view('transaction.history', [
            'transactions' => Transaction::latest()->get(),
            'qris' => $transactionQris,
            'cash' => $transactionCash
        ]);
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'total' => 'required|numeric|min:0',
            'pay_total' => 'required|numeric|min:0',
            'metode' => 'required|in:QRIS,CASH',
        ]);

        // Cek apakah cart kosong
        $carts = Cart::all();
        if ($carts->isEmpty()) {
            return back()->with('error', 'Keranjang masih kosong. Silakan tambahkan item terlebih dahulu');
        }

        // Validasi pay_total >= total
        if ($request->pay_total < $request->total) {
            return back()->with('error', 'Uang pembayaran tidak mencukupi');
        }

        // Validasi stok untuk setiap item di cart
        foreach ($carts as $cart) {
            $item = Item::find($cart->item_id);
            if (!$item) {
                return back()->with('error', 'Item tidak ditemukan');
            }
            if ($item->stock < $cart->quantity) {
                return back()->with('error', 'Stok "' . $item->name . '" tidak mencukupi. Sisa stok: ' . $item->stock);
            }
        }

        $validateData = [
            'user_id' => auth()->user()->id,
            'date' => now(),
            'total' => $request->total,
            'pay_total' => $request->pay_total,
            'metode' => $request->metode,
        ];

        $transaction = Transaction::create($validateData);

        foreach ($carts as $cart) {
            TransactionDetail::create([
                'transaction_id' => $transaction->id,
                'item_id' => $cart->item_id,
                'quantity' => $cart->quantity,
                'metode' => $cart->metode,
            ]);

            $item = Item::find($cart->item_id);
            if ($item) {
                $item->stock -= $cart->quantity;
                if ($item->stock < 0) {
                    $item->stock = 0;
                }
                $item->save();
            }
        }

        Cart::truncate();

        return redirect('/transaction/' . $transaction->id)->with('success', 'Transaksi berhasil diproses');
    }
}
