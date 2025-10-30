<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Supplier;
use App\Models\Toy;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalToys = Toy::count();
        $totalCategories = Category::count();
        $totalSuppliers = Supplier::count();
        $totalStok = Toy::sum('stok');
        $lowStockToys = Toy::where('stok', '<', 10)->with(['category', 'supplier'])->get();

        return view('dashboard', compact(
            'totalToys',
            'totalCategories',
            'totalSuppliers',
            'totalStok',
            'lowStockToys'
        ));
    }
}