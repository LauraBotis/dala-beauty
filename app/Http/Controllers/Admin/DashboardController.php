<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\User;
use App\Models\Brand;
use App\Models\DiscountCode;
use App\Models\Order;



class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $totalUsers = User::count();
        $totalBrands = Brand::count();
        $ordersCount = Order::count();


        
        $activeDiscount = DiscountCode::where('is_active', true) ->whereDate('expires_at', '>=', now()) ->first();

        return view('admin.dashboard', compact(
            'totalProducts',
            'totalCategories',
            'totalUsers',
            'totalBrands',
            'activeDiscount',
            'ordersCount'
        ));
    }
}
