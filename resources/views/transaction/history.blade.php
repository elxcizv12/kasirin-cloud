@extends('layouts.app')

@section('title', 'Transaction History')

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

    <div class="row">
        <div class="col-12 mb-3">
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="fw-bold text-dark mb-0"><i class="bi bi-clock-history"></i> Riwayat Transaksi</h4>
                <a href="/transaction" class="btn btn-primary">
                    <i class="bi bi-cart-plus"></i> New Transaction
                </a>
            </div>
        </div>
    </div>

    {{-- Summary Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="dashboard-card bg-blue">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="card-value">Rp {{ number_format($cash) }}</div>
                        <div class="card-label"><i class="bi bi-cash"></i> Total CASH</div>
                    </div>
                    <div class="card-icon"><i class="bi bi-cash"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="dashboard-card bg-purple">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="card-value">Rp {{ number_format($qris) }}</div>
                        <div class="card-label"><i class="bi bi-phone"></i> Total QRIS</div>
                    </div>
                    <div class="card-icon"><i class="bi bi-phone"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="dashboard-card bg-green">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="card-value">Rp {{ number_format($cash + $qris) }}</div>
                        <div class="card-label"><i class="bi bi-cash-stack"></i> Total Semua</div>
                    </div>
                    <div class="card-icon"><i class="bi bi-cash-stack"></i></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Transactions Table --}}
    <div class="card">
        <div class="card-header">
            <i class="bi bi-receipt"></i> {{ __('Daftar Transaksi') }}
        </div>

        <div class="card-body">
            @if ($transactions->count())
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Date</th>
                                <th>Served By</th>
                                <th>Total</th>
                                <th>Pay Total</th>
                                <th>Metode</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($transactions as $transaction)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ \Carbon\Carbon::parse($transaction->date)->format('d/m/Y H:i') }}</td>
                                    <td>{{ $transaction->user->name }}</td>
                                    <td class="price-display">Rp {{ number_format($transaction->total) }}</td>
                                    <td>Rp {{ number_format($transaction->pay_total) }}</td>
                                    <td>
                                        @if ($transaction->metode == 'QRIS')
                                            <span class="badge bg-purple">{{ $transaction->metode }}</span>
                                        @else
                                            <span class="badge bg-success">{{ $transaction->metode }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="/transaction/{{ $transaction->id }}" class="btn btn-sm btn-info">
                                            <i class="bi bi-eye"></i> Detail
                                        </a>
                                        <form action="/deleteTransaction/{{ $transaction->id }}" method="POST" class="d-inline" data-confirm="Apakah Anda yakin ingin menghapus transaksi ini?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="bi bi-trash"></i> Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-state">
                    <div class="empty-icon"><i class="bi bi-receipt"></i></div>
                    <p>Belum ada transaksi. Silakan buat transaksi baru.</p>
                    <a href="/transaction" class="btn btn-primary btn-sm"><i class="bi bi-cart-plus"></i> New Transaction</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
