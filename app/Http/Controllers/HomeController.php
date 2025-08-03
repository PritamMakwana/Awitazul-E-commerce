<?php

namespace App\Http\Controllers;

use Exception;
use Modules\Catalog\Models\Product;
use Modules\Catalog\Models\Category;
use CodeHunger\Admin\Blog\Models\Blog;
use CodeHunger\Admin\ContactUs\Models\ContactUs;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        try {
            $enquiry = ContactUs::count();
            $blog = Blog::count();
            $products = Product::count();
            $category = Category::count();
            return view('home', compact('enquiry', 'blog', 'products', 'category'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
