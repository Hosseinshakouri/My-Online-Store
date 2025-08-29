<?php

namespace App\Http\Controllers\Home;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product; // Import the Product model
use Illuminate\Http\Request;

class ShopsController extends Controller
{
    public function index(Request $request)
    {
        // بررسی آیا کاربر در حال جستجو است
        if ($request->has('search')) {
            $products = Product::where('title', 'LIKE', '%' . $request->input('search') . '%')->get();
        } else {
            $products = Product::all(); // اگر جستجو نشده باشد، همه محصولات را دریافت کن
        }

        // دریافت همه دسته‌بندی‌ها
        $categories = Category::all();

        // بازگشت به ویو همراه با محصولات و دسته‌بندی‌ها
        return view('frontend.products.shop', compact('products', 'categories'));
    }
}
