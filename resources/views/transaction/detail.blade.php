@extends('layouts.app')

@section('title', 'Transaction Detail')

@section('content')
<div class="container">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card nota-card">
                <div class="card-body">

                    {{-- Nota Header --}}
                    <div class="nota-header">
                        <h4><i class="bi bi-receipt-cutoff"></i> Kasirin</h4>
                        <p class="mb-1 text-muted small">Jl. Cloud Computing No. 1</p>
                        <p class="mb-0 text-muted small">{{ \Carbon\Carbon::parse($transaction->date)->format('d/m/Y H:i') }}</p>
                    </div>

                    {{-- Info Transaksi --}}
                    <div class="row mb-3 small">
                        <div class="col-6">
                            <span class="text-muted">No. Transaksi:</span><br>
                            <strong>#{{ $transaction->id }}</strong>
                        </div>
                        <div class="col-6 text-end">
                            <span class="text-muted">Kasir:</span><br>
                            <strong>{{ $transaction->user->name }}</strong>
                        </div>
                    </div>

                    {{-- Items Table --}}
                    <table class="table table-sm table-borderless">
                        <thead>
                            <tr class="border-bottom">
                                <th>Item</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($details as $d)
                                <tr>
                                    <td>{{ optional(\App\Models\Item::find($d->item_id))->name ?? 'Item#' . $d->item_id }}</td>
                                    <td class="text-center">{{ $d->quantity }}</td>
                                    <td class="text-end price-display">
                                        Rp {{ number_format($d->quantity * optional(\App\Models\Item::find($d->item_id))->price) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="nota-divider"></div>

                    {{-- Totals --}}
                    <table class="table table-sm table-borderless">
                        <tbody>
                            <tr>
                                <td><strong>Grand Total</strong></td>
                                <td class="text-end price-display"><strong>Rp {{ number_format($transaction->total) }}</strong></td>
                            </tr>
                            <tr>
                                <td>Pay Total</td>
                                <td class="text-end">Rp {{ number_format($transaction->pay_total) }}</td>
                            </tr>
                            <tr>
                                <td>Return</td>
                                <td class="text-end @if($transaction->pay_total - $transaction->total > 0) text-success @endif">
                                    Rp {{ number_format($transaction->pay_total - $transaction->total) }}
                                </td>
                            </tr>
                            <tr class="border-top">
                                <td>Metode Pembayaran</td>
                                <td class="text-end">
                                    @if ($transaction->metode == 'QRIS')
                                        <span class="badge bg-purple">QRIS</span>
                                    @else
                                        <span class="badge bg-success">CASH</span>
                                    @endif
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="nota-divider"></div>

                    <p class="text-center text-muted small mb-3">Terima kasih telah berbelanja!</p>

                    {{-- Actions --}}
                    <div class="d-flex justify-content-center gap-2">
                        <a href="/transaction-history" class="btn btn-sm btn-secondary">
                            <i class="bi bi-arrow-left"></i> Back
                        </a>
                        <button class="btn btn-sm btn-primary" onclick="window.print();">
                            <i class="bi bi-printer"></i> Print
                        </button>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
