<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalAdmins = User::where('role', User::ROLE_ADMIN)->count();
        $totalStaff = User::where('role', User::ROLE_STAFF)->count();
        $totalUsers = User::where('role', User::ROLE_USER)->count();
        $totalProducts = Product::count();
        $totalActiveUsers = User::where('status', User::STATUS_ACTIVE)->count();
        $totalInactiveUsers = User::where('status', User::STATUS_INACTIVE)->count();

        // Placeholder revenue: total nilai produk yang ditambahkan bulan ini (price * stock)
        $monthlyRevenue = Product::query()
            ->whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->sum(DB::raw('price * stock'));

        $lowStockProducts = Product::where('stock', '<=', 5)->count();

        $recentUsers = User::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalAdmins',
            'totalStaff',
            'totalUsers',
            'totalProducts',
            'totalActiveUsers',
            'totalInactiveUsers',
            'monthlyRevenue',
            'lowStockProducts',
            'recentUsers'
        ));
    }
}