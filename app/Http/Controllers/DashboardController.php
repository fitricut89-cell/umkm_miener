<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Statistik utama saja
        $totalProducts = \App\Models\Product::count();
        $totalSales = \App\Models\Sale::count();
        $totalRevenue = \App\Models\Sale::sum('grand_total');
        
        // Recent sales
        $recentSales = \App\Models\Sale::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        return view('dashboard', compact(
            'user',
            'totalProducts', 
            'totalSales', 
            'totalRevenue',
            'recentSales'
        ));
    }
}