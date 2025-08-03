<?php

namespace Modules\Frontend\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Modules\Catalog\Models\Product;
use App\Http\Controllers\Controller;
use Modules\Catalog\Models\Category;

class CategoryController extends Controller
{
    /**
     * Display the category page with its products.
     *
     * @method GET /category/{slug}
     * @param string $slug The unique slug of the category.
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function index($slug)
    {
        try {
            $category = Category::where('slug', $slug)->firstOrFail();

            return view('frontend::category.index', compact('category'));
        } catch (Exception $e) {
            Log::error("Error in " . __FUNCTION__ . ": " . $e->getMessage());
            return back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    /**
     * Fetch products for a specific category via AJAX request.
     *
     * @method GET /category/{slug}/products
     * @param Request $request The HTTP request object.
     * @param string $slug The unique slug of the category.
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
     */
    public function fetchProducts(Request $request, $slug)
    {
        try {
            $category = Category::where('slug', $slug)->firstOrFail();
            $products = Product::where('category_id', $category->id)
                ->orderBy('visible_priority_no', 'asc')
                ->paginate(6);

            return response()->json([
                'products' => view('frontend::homepage.partials.product-list', compact('products'))->render(),
                'pagination' => $products->links('pagination::bootstrap-4')->render(),
            ]);
        } catch (Exception $e) {
            Log::error("Error in " . __FUNCTION__ . ": " . $e->getMessage());
            return back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    /**
     * Fetch all categories for mobile navigation modal.
     *
     * @method GET /categories/list
     * @return \Illuminate\Http\JsonResponse
     */
    public function list()
    {
        try {
            $categories = Category::select('id', 'name', 'en_name', 'slug', 'visible_priority_no')
                ->orderBy('visible_priority_no', 'asc')->get();
            return response()->json(['categories' => $categories]);
        } catch (Exception $e) {
            Log::error("Error fetching categories: " . $e->getMessage());
            return response()->json(['error' => 'Unable to fetch categories'], 500);
        }
    }
}
