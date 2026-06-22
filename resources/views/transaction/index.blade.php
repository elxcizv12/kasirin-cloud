@extends('layouts.app')

@section('title', 'Transactions')

@section('content')
<div class="container">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('failed'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle"></i> {{ session('failed') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-12 mb-3">
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="fw-bold text-dark mb-0"><i class="bi bi-cart-check"></i> Transactions</h4>
                <a href="/transaction-history" class="btn btn-info">
                    <i class="bi bi-clock-history"></i> History Transactions
                </a>
            </div>
        </div>
    </div>

    <div class="row">

        {{-- Left Column: Item List --}}
        <div class="col-md-7 mb-3">
            <div class="card h-100">
                <div class="card-header">
                    <i class="bi bi-box-seam"></i> {{ __('Daftar Barang') }}
                </div>

                <div class="card-body">
                    @if ($items->count())
                        <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                            <table class="table">
                                <thead class="table-light" style="position: sticky; top: 0;">
                                    <tr>
                                        <th>No</th>
                                        <th>Category</th>
                                        <th>Item</th>
                                        <th>Stock</th>
                                        <th>Price</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($items as $item)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td><span class="badge bg-info">{{ $item->category->name }}</span></td>
                                            <td>{{ $item->name }}</td>
                                            <td>
                                                @if ($item->stock == 0)
                                                    <span class="badge bg-danger">Habis</span>
                                                @elseif ($item->stock <= 5)
                                                    <span class="badge bg-warning text-dark">{{ $item->stock }}</span>
                                                @else
                                                    <span class="badge bg-success">{{ $item->stock }}</span>
                                                @endif
                                            </td>
                                            <td class="price-display">Rp {{ number_format($item->price) }}</td>
                                            <td>
                                                <form action="/transaction" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="item_id" value="{{ $item->id }}">
                                                    <input type="hidden" name="quantity" value="1">
                                                    @if ($item->stock > 0)
                                                        <button type="submit" class="btn btn-success btn-sm">
                                                            <i class="bi bi-cart-plus"></i> Add Cart
                                                        </button>
                                                    @else
                                                        <button type="button" class="btn btn-secondary btn-sm" disabled>
                                                            <i class="bi bi-cart-x"></i> Habis
                                                        </button>
                                                    @endif
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="empty-state">
                            <div class="empty-icon"><i class="bi bi-box-seam"></i></div>
                            <p>Semua barang sudah ada di keranjang atau stok habis.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Right Column: Cart & Checkout --}}
        <div class="col-md-5 mb-3">
            <div class="card h-100">
                <div class="card-header">
                    <i class="bi bi-cart"></i> {{ __('Keranjang') }}
                </div>

                <div class="card-body">
                    @if ($carts->count())
                        <div class="table-responsive" style="max-height: 250px; overflow-y: auto;">
                            <table class="table table-sm">
                                <thead class="table-light" style="position: sticky; top: 0;">
                                    <tr>
                                        <th>Item</th>
                                        <th>Qty</th>
                                        <th>Subtotal</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($carts as $cart)
                                        <tr>
                                            <td>{{ $cart->name }}</td>
                                            <td>
                                                <form action="/transaction/{{ $cart->cart->id }}" method="POST" class="d-flex align-items-center gap-1">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="number" class="form-control form-control-sm" style="width: 60px;" name="quantity" value="{{ $cart->cart->quantity }}" min="1" max="{{ $cart->stock + $cart->cart->quantity }}" id="qty-{{ $loop->iteration }}">
                                                    <input type="hidden" name="price" value="{{ $cart->price }}" class="price-{{ $loop->iteration }}">
                                                    <input type="hidden" name="stock" value="{{ $cart->stock }}">
                                                    <button type="submit" class="btn btn-sm btn-success d-none btn-update-{{ $loop->iteration }}">
                                                        <i class="bi bi-arrow-repeat"></i>
                                                    </button>
                                                </form>
                                            </td>
                                            <td class="price-display">
                                                Rp <span class="subtotalItem-{{ $loop->iteration }}">{{ number_format($cart->price * $cart->cart->quantity) }}</span>
                                            </td>
                                            <td>
                                                <form action="/transaction/{{ $cart->cart->id }}" method="POST" class="d-inline" data-confirm="Apakah Anda yakin ingin menghapus item ini dari keranjang?">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger btn-delete-{{ $loop->iteration }}">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        {{-- Summary & Checkout --}}
                        <form action="/transaction_detail" method="POST" id="checkoutForm">
                            @csrf
                            <table class="table table-sm transaction-summary mt-2 mb-0">
                                <tbody>
                                    <tr>
                                        <td><b>Grand Total</b></td>
                                        <td><b>:</b></td>
                                        <td>
                                            <input type="number" name="total" class="form-control form-control-sm" id="total" readonly value="{{ $carts->sum(function($item_in_cart){return $item_in_cart->cart->quantity * $item_in_cart->price;}) }}">
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><b>Pay Total</b></td>
                                        <td><b>:</b></td>
                                        <td>
                                            <input type="number" name="pay_total" class="form-control form-control-sm @error('pay_total') is-invalid @enderror" id="pay" placeholder="0">
                                            @error('pay_total')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><b>Return</b></td>
                                        <td><b>:</b></td>
                                        <td>
                                            <input type="text" class="form-control form-control-sm" id="return" readonly>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><b>Metode</b></td>
                                        <td><b>:</b></td>
                                        <td>
                                            <select class="form-select form-select-sm" id="metodeSelect" name="metode">
                                                <option value="">-- Pilih --</option>
                                                <option value="QRIS">QRIS</option>
                                                <option value="CASH">CASH</option>
                                            </select>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                            <div class="d-flex gap-2 mt-3">
                                <a href="/transaction" class="btn btn-sm btn-warning">
                                    <i class="bi bi-arrow-counterclockwise"></i> Reset
                                </a>
                                <button type="submit" class="btn btn-sm btn-primary" id="confirmCheckout">
                                    <i class="bi bi-check-lg"></i> Checkout
                                </button>
                            </div>
                        </form>
                    @else
                        <div class="empty-state">
                            <div class="empty-icon"><i class="bi bi-cart"></i></div>
                            <p>Keranjang masih kosong. Silakan pilih barang di daftar sebelah kiri.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
