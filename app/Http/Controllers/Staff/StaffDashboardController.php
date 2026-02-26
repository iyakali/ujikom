<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Product;

class StaffDashboardController extends Controller
{
    public function index()
    {
        return view('staff.dashboard', [
            'totalProducts' => Product::count(),
        ]);
    }
}
