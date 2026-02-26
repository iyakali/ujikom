<?php

namespace App\Http\Controllers;

use App\Models\Product;

class UserDashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'totalProducts' => Product::count(),
        ]);
    }
}
