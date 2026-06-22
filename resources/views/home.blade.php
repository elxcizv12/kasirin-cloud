@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-12">
            <h4 class="fw-bold text-dark">
                <i class="bi bi-speedometer2"></i> Dashboard
            </h4>
            <p class="text-muted">Selamat datang, {{ Auth::user()->name }}!</p>
        </div>
    </div>

    @if (session('status'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle"></i> {{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-md-4 col-6">
            <div class="dashboard-card bg-indigo">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="card-value">{{ $totalCategories }}</div>
                        <div class="card-label"><i class="bi bi-tags"></i> Total Categories</div>
                    </div>
                    <div class="card-icon"><i class="bi bi-tags"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-6">
            <div class="dashboard-card bg-teal">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="card-value">{{ $totalItems }}</div>
                        <div class="card-label"><i class="bi bi-box-seam"></i> Total Items</div>
                    </div>
                    <div class="card-icon"><i class="bi bi-box-seam"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-6">
            <div class="dashboard-card bg-orange">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="card-value">{{ $totalTransactions }}</div>
                        <div class="card-label"><i class="bi bi-receipt"></i> Total Transaksi</div>
                    </div>
                    <div class="card-icon"><i class="bi bi-receipt"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-6">
            <div class="dashboard-card bg-green">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="card-value">Rp {{ number_format($totalRevenue) }}</div>
                        <div class="card-label"><i class="bi bi-cash-stack"></i> Total Pemasukan</div>
                    </div>
                    <div class="card-icon"><i class="bi bi-cash-stack"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-6">
            <div class="dashboard-card bg-blue">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="card-value">Rp {{ number_format($totalCash) }}</div>
                        <div class="card-label"><i class="bi bi-cash"></i> Pemasukan CASH</div>
                    </div>
                    <div class="card-icon"><i class="bi bi-cash"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-6">
            <div class="dashboard-card bg-purple">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="card-value">Rp {{ number_format($totalQris) }}</div>
                        <div class="card-label"><i class="bi bi-phone"></i> Pemasukan QRIS</div>
                    </div>
                    <div class="card-icon"><i class="bi bi-phone"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-md-4">
            <div class="card text-center h-100">
                <div class="card-body">
                    <i class="bi bi-tags" style="font-size: 2.5rem; color: #5c6bc0;"></i>
                    <h5 class="mt-2">Categories</h5>
                    <p class="text-muted small">Kelola kategori barang</p>
                    <a href="/category" class="btn btn-primary btn-sm"><i class="bi bi-arrow-right"></i> Go to Categories</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center h-100">
                <div class="card-body">
                    <i class="bi bi-box-seam" style="font-size: 2.5rem; color: #26a69a;"></i>
                    <h5 class="mt-2">Items</h5>
                    <p class="text-muted small">Kelola daftar barang</p>
                    <a href="/item" class="btn btn-primary btn-sm"><i class="bi bi-arrow-right"></i> Go to Items</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center h-100">
                <div class="card-body">
                    <i class="bi bi-cart-check" style="font-size: 2.5rem; color: #ff7722;"></i>
                    <h5 class="mt-2">Transactions</h5>
                    <p class="text-muted small">Buat transaksi baru</p>
                    <a href="/transaction" class="btn btn-primary btn-sm"><i class="bi bi-arrow-right"></i> Go to Transactions</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
