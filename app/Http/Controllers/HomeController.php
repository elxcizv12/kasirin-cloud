<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\Transaction;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $totalCategories = Category::count();
        $totalItems = Item::count();
        $totalTransactions = Transaction::count();
        $totalRevenue = Transaction::sum('total');
        $totalCash = Transaction::where('metode', 'CASH')->sum('total');
        $totalQris = Transaction::where('metode', 'QRIS')->sum('total');

        return view('home', compact(
            'totalCategories',
            'totalItems',
            'totalTransactions',
            'totalRevenue',
            'totalCash',
            'totalQris'
        ));
    }
}
