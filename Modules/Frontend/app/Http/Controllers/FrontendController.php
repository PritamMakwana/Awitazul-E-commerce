<?php

namespace Modules\Frontend\Http\Controllers;

use Exception;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Modules\Catalog\Models\Product;
use App\Http\Controllers\Controller;
use App\Mail\ProductCommentNotification;
use Illuminate\Support\Facades\Mail;
use Modules\Catalog\Models\Category;
use CodeHunger\Admin\Blog\Models\Blog;
use CodeHunger\Admin\Comments\Models\Comment;
use CodeHunger\Admin\Blog\Models\BlogCategory;
use CodeHunger\Admin\Testimonials\Models\Testimonial;

class FrontendController extends Controller
{
    /**
     * @method GET
     * @url /
     * @name frontend.index
     * @description Displays the homepage with a list of all products.
     * @return \Illuminate\View\View
     */
    public function index()
    {
        seo()->setTitle(getTranslatedConfig('home_meta_title', 'en_home_meta_title'))
            ->setDescription(getTranslatedConfig('home_meta_description', 'en_home_meta_description'))
            ->setKeywords(getTranslatedConfig('home_meta_keywords', 'en_home_meta_keywords'));

        $products = Product::where('is_featured', '1')->orderBy('created_at', 'asc')->paginate(6);
        $categories = Category::orderBy('visible_priority_no', 'asc')->get();
        $randomProducts = Product::where('is_featured', '1')->inRandomOrder()->take(10)->get();

        $blogs = Blog::where('is_published', 'true')
            ->orderBy('publish_date', 'asc')
            ->paginate(6);
        $blogCategories = BlogCategory::orderBy('name', 'asc')->get();

        $testimonials = Testimonial::get();

        return view('frontend::homepage.index', compact('products', 'categories', 'randomProducts', 'blogs', 'blogCategories', 'testimonials'));
    }

    /**
     * Filter products based on category and return paginated results via AJAX.
     *
     * @method GET /filter-products
     * @param \Illuminate\Http\Request $request The HTTP request instance containing category_id and page.
     * @return \Illuminate\Http\JsonResponse The JSON response containing the rendered products and pagination HTML.
     */
    public function filterProducts(Request $request)
    {
        $categoryId = $request->input('category_id');
        $page = $request->input('page', 1);

        if ($categoryId == "0") {
            $products = Product::where('is_featured', '1')->orderBy('visible_priority_no', 'asc')->paginate(6, ['*'], 'page', $page);
        } else {
            $products = Product::where('is_featured', '1')->where('category_id', $categoryId)
                ->orderBy('visible_priority_no', 'asc')
                ->paginate(6, ['*'], 'page', $page);
        }
        return response()->json([
            'products' => view('frontend::homepage.partials.product-list', compact('products'))->render(),
            'pagination' => $products->links('pagination::bootstrap-4')->render(),
        ]);
    }

    /**
     * Filter blogs based on category and return paginated results via AJAX.
     *
     * @method GET /filter-blogs
     * @param \Illuminate\Http\Request $request The HTTP request instance containing category_id and page.
     * @return \Illuminate\Http\JsonResponse The JSON response containing the rendered blogs and pagination HTML.
     */
    public function filterBlogs(Request $request)
    {
        $categoryId = $request->input('category_id');
        $page = $request->input('page', 1);
        if ($categoryId == "0") {
            $blogs = Blog::where('is_published', 'true')
                ->orderBy('publish_date', 'desc')
                ->paginate(6, ['*'], 'page', $page);
        } else {
            $blogs = Blog::where('is_published', 'true')
                ->whereHas('categories', function ($query) use ($categoryId) {
                    $query->where('blog_categories.id', $categoryId);
                })
                ->orderBy('publish_date', 'desc')
                ->paginate(6, ['*'], 'page', $page);
        }
        return response()->json([
            'blogs' => view('frontend::homepage.partials.blogs-list', compact('blogs'))->render(),
            'pagination' => $blogs->links('pagination::bootstrap-4')->render(),
        ]);
    }
    /**
     * @method GET
     * @url /product/{slug}
     * @name product.details
     * @description Displays detailed information about a specific product based on its slug.
     * @param string $slug The slug of the product.
     * @return \Illuminate\View\View
     */
    public function productDetails($slug)
    {

        $product = Product::where('is_featured', '1')->where('slug', $slug)->with('gallery')->firstOrFail();

        $randomProducts = Product::where('is_featured', '1')->inRandomOrder()->take(10)->get();

        $locale = app()->getLocale();
        $local = empty($locale) ? ' ' : $locale;
        $local = $local == 'en' ? 'en_' : '';

        seo()->setTitle($product->{$local . 'meta_title'})
            ->setDescription(strip_tags($product->{$local . 'meta_description'}))
            ->setKeywords($product->{$local . 'meta_keywords'});

        return view('frontend::homepage.product-details', compact('product', 'randomProducts'));
    }



    /**
     * Store a new comment for a product.
     *
     * @method POST /comments/store
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
     */
    public function storeComment(Request $request)
    {

        try {
            $request->validate([
                'product_id' => 'required|exists:products,id',
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'subject' => 'required|in:review,suggestion,price enquiry',
                'message' => 'required|string|min:5|max:1000',
            ]);

            $comment = Comment::create([
                'product_id' => $request->product_id,
                'name' => $request->name,
                'email' => $request->email,
                'subject' => $request->subject,
                'message' => $request->message,
                'status' => 'pending',
            ]);

            Mail::to(env('MAIL_FROM_ADDRESS'))->send(new ProductCommentNotification($comment));

            if ($request->ajax()) {
                return response()->json(['success' => __('frontend.comment_success')]);
            }

            return back()->with('success', __('frontend.comment_success'));
        } catch (Exception $e) {
            Log::error('Error storing comment: ' . $e->getMessage(), ['exception' => $e]);
            if ($request->ajax()) {
                return response()->json(['error' => 'Something went wrong. Please try again.'], 500);
            }
            return back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    /**
     * Fetch and return paginated approved comments for a specific product.
     *
     * @method GET /fetch-comments/{productId}
     * @param Request $request
     * @param int $productId
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
     */
    public function fetchComments(Request $request, $productId)
    {
        try {
            $comments = Comment::where('product_id', $productId)
                ->where('status', 'approved')
                ->latest()
                ->paginate(5);
            return response()->json([
                'comments' => view('frontend::homepage.partials.comments', compact('comments'))->render(),
                'nextPage' => $comments->nextPageUrl(),
                'prevPage' => $comments->previousPageUrl(),
            ]);
        } catch (Exception $e) {
            Log::error('Error storing fetchComments: ' . $e->getMessage(), ['exception' => $e]);
            return back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    /**
     * Display the details of a specific blog.
     *
     *  /blog/{slug}
     * blog.details
     * @method GET
     *
     * @param string $slug The unique slug of the blog.
     * @return \Illuminate\View\View Rendered view for the blog details.
     *
     */
    public function blogDetails($slug)
    {
        $blog = Blog::where('slug', $slug)
            ->where('is_published', 'true')
            ->firstOrFail();

        $locale = app()->getLocale();
        $local = empty($locale) ? ' ' : $locale;
        $local = $local == 'en' ? 'en_' : '';

        seo()->setTitle($blog->seo?->{$local . 'title'} ?? $blog->{$local . 'title'})
            ->setDescription($blog->seo?->{$local . 'description'} ?? Str::limit(strip_tags($blog->{$local . 'content'}), 150))
            ->setKeywords($blog->seo?->{$local . 'keywords'} ?? 'blog, article');

        $relatedBlogs = Blog::where('id', '!=', $blog->id)
            ->where('is_published', 'true')
            ->inRandomOrder()
            ->take(10)
            ->get();

        return view('frontend::homepage.blog-details', compact('blog', 'relatedBlogs'));
    }

    /**
     * Handle the product search request.
     *
     * @method GET /search-products
     * @param \Illuminate\Http\Request $request The incoming HTTP request containing the search query.
     * @return \Illuminate\Http\JsonResponse A JSON response with the matching products.
     */
    public function searchProducts(Request $request)
    {
        $query = $request->get('query');
        $products = Product::where('is_featured', '1')->select('id', 'title', 'slug', 'regular_price', 'thumbnail')
            ->where('title', 'like', '%' . $query . '%')
            ->get();

        return response()->json($products);
    }
}
