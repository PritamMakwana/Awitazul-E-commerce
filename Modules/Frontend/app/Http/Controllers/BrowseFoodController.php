<?php

namespace Modules\Frontend\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Catalog\Models\Category;
use Modules\Catalog\Models\Product;

class BrowseFoodController extends Controller
{

    /**
     * Display the filtered list of products based on price range and category.
     *
     * @method GET /browse-food
     * @param \Illuminate\Http\Request $request
     *     - price_range: (optional) Filter products by price range (e.g., "0-100", "1000-above", "all").
     *     - category: (optional) Filter products by category ID (e.g., "1", "2", "all").
     * @return \Illuminate\View\View|\Illuminate\Http\JsonResponse
     *     - If not an AJAX request, returns the "browse-food" view with products and categories data.
     *     - If an AJAX request, returns a JSON response containing the rendered HTML for products.
     */
    public function index(Request $request)
    {
        seo()->setTitle(getConfig('home_meta_title'))
            ->setDescription(getConfig('home_meta_description'))
            ->setKeywords(getConfig('home_meta_keywords'));

        $query = Product::query();

        if ($request->has('price_range') && $request->price_range !== 'all') {
            $priceRange = $request->price_range;
            if ($priceRange == '1000-above') {
                $query->where('discount_price', '>=', 1000);
            } else {
                [$min, $max] = explode('-', $priceRange);
                $query->whereBetween('discount_price', [$min, $max]);
            }
        }

        if ($request->has('category') && $request->category !== 'all') {
            $query->where('category_id', $request->category);
        }

        $products = $query->orderBy('created_at', 'asc')->paginate(6);

        if ($request->ajax()) {
            $html = view('frontend::browse-food.partials.products', compact('products'))->render();
            return response()->json(['html' => $html]);
        }

        $categories = Category::all();
        return view('frontend::browse-food.browse-food', compact('products', 'categories'));
    }
}
