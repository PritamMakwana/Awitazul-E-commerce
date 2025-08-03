<?php

namespace Modules\Catalog\Http\Controllers;

use Exception;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Imports\ProductImport;
use App\Jobs\ProcessProductFile;
use App\Jobs\ProcessProductVideo;
use Illuminate\Support\Facades\Log;
use Modules\Catalog\Models\Product;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Catalog\Models\Category;
use App\Jobs\ProcessProductThumbnail;
use Illuminate\Support\Facades\Storage;
use App\Jobs\ProcessProductGalleryImage;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;
use Modules\Catalog\Models\ProductGallery;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @method GET
     * @url /catalog/admin/product
     * @name catalog.admin.product.index
     * @return Renderable
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $products = Product::select(['id', 'title', 'slug', 'thumbnail', 'is_featured', 'visible_priority_no', 'category_id', 'created_at']);

            // Apply category filter if selected
            if ($request->has('category_id') && !empty($request->category_id)) {
                $products->where('category_id', $request->category_id);
            }

            // Apply sorting by visible_priority_no
            $orderBy = $request->get('order_by', 'asc'); // Default to ascending
            $products->orderBy('visible_priority_no', $orderBy);

            return DataTables::of($products)
                ->addColumn('thumbnail', function ($product) {
                    return '<img src="' . $product->thumbnail . '" height="100" width="100">';
                })
                ->addColumn('is_featured', function ($product) {
                    return $product->is_featured;
                })
                ->addColumn('visible_priority_no', function ($product) {
                    return $product->visible_priority_no;
                })
                ->addColumn('actions', function ($product) {
                    return '<a class="btn btn-primary btn-sm" href="' . route('catalog.admin.product.edit', $product->id) . '">
                                <i class="fas fa-edit fa-fw" title="Editar Producto"></i>
                            </a>
                            <a class="btn btn-warning btn-sm" target="_blank" href="' . route('product.details', $product->slug) . '">
                                <i class="fas fa-eye fa-fw" title="Ver Detalles"></i>
                            </a>
                            <button class="delete-product btn btn-danger btn-sm" data-id="' . $product->id . '">
                                <i class="fas fa-times fa-fw" title="Eliminar Producto"></i>
                            </button>';
                })
                ->rawColumns(['thumbnail', 'is_featured', 'visible_priority_no', 'actions'])
                ->make(true);
        }

        // Fetch categories for dropdown
        $categories = Category::all();

        return view('catalog::catalog.product.index', compact('categories'));
    }

    /**
     * Show the form for creating a new product.
     *
     * @method GET
     * @url /catalog/admin/product/create
     * @name catalog.admin.product.create
     * @return Renderable
     */
    public function create()
    {
        $categories = Category::orderBy('created_at', 'desc')->get();
        return view('catalog::catalog.product.create', compact('categories'));
    }

    /**
     * Store a newly created product in storage.
     *
     * @method POST
     * @url /catalog/admin/product/store
     * @name catalog.admin.product.store
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'short_description' => 'required|string',
            // 'regular_price' => 'required|numeric',
            // 'tax_rate' => 'nullable|numeric',
            // 'discount_price' => 'nullable|numeric',
            'thumbnail' => 'required|image|mimes:jpeg,png,jpg,gif',
            'gallery_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif',
            'meta_title' => 'nullable|max:255',
            'meta_description' => 'nullable|max:500',
            'meta_keywords' => 'nullable|max:255',
            'video' => 'nullable|file|mimes:mp4,mov,avi',
            'pdf_file' => 'nullable|mimes:pdf',
        ], [
            'category_id.required' => 'Please select a category.',
            'category_id.exists' => 'The selected category does not exist.',
        ]);

        $data = $request->except('_token', 'gallery_images', 'name');

        $data['in_stock'] = $request->in_stock == "on" ? '1' : '0';
        $data['is_featured'] = $request->is_featured == "on" ? '1' : '0';
        $data['slug'] =  Str::slug($request->title);
        $data['en_slug'] =  Str::slug($request->en_title);

        if ($request->hasFile('video')) {
            $data['video'] = saveVideoFile($request->file('video'), 'product-videos');
        }
        if ($request->hasFile('pdf_file')) {
            $data['pdf_file'] = saveCompressedPdf($request->file('pdf_file'), 'product-pdfs');
        }

        if ($request->hasFile('en_video')) {
            $data['en_video'] = saveVideoFile($request->file('en_video'), 'product-videos');
        }
        if ($request->hasFile('en_pdf_file')) {
            $data['en_pdf_file'] = saveCompressedPdf($request->file('en_pdf_file'), 'product-pdfs');
        }


        $product = Product::Create($data);

        if ($request->hasFile('thumbnail')) {
            $thumbnail = $request->file('thumbnail')->store('temp');
            ProcessProductThumbnail::dispatch($thumbnail, $product->id);
        }

        // if ($request->hasFile('pdf_file')) {
        //     $pdfFile = $request->file('pdf_file')->store('temp');
        //     ProcessProductFile::dispatch($pdfFile, $product->id);
        // }

        // if ($request->hasFile('video')) {
        //     $videoFile = $request->file('video')->store('temp');
        //     ProcessProductVideo::dispatch($videoFile, $product->id);
        // }



        if ($request->hasFile('gallery_images')) {

            $croppedImages = [];
            $originalImages = [];
            foreach ($request->file('gallery_images') as $image) {

                $originalName = $image->getClientOriginalName();
                if (str_starts_with($originalName, 'cropped_')) {
                    $croppedImages[] = $image->store('temp');
                } else {
                    $originalImages[] = $image->store('temp');
                }
            }

            ProcessProductGalleryImage::dispatch($croppedImages, $product->id);
            ProcessProductGalleryImage::dispatch($originalImages, $product->id, true);
        }

        return redirect()->route('catalog.admin.product')->with('success', 'Product created successfully!');
    }

    /**
     * Show the form for editing the specified product.
     *
     * @method GET
     * @url /catalog/admin/product/{product}/edit
     * @name catalog.admin.product.edit
     * @param Product $product
     * @return Renderable
     */
    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('catalog::catalog.product.edit', compact('product', 'categories'));
    }


    /**
     * Display the details of a specific product.
     *
     * @method GET
     * @url /catalog/admin/product/{product}/view
     * @name catalog.admin.product.view
     * @param Product $product The product model instance being viewed.
     * @return \Illuminate\View\View
     * @description Fetches the details of a specific product and displays them
     * along with the list of all categories in the admin view.
     */
    public function view(Product $product)
    {
        $categories = Category::all();
        return view('catalog::catalog.product.view', compact('product', 'categories'));
    }

    /**
     * Update the specified product in storage.
     *
     * @method PUT
     * @url /catalog/admin/product/{product}
     * @name catalog.admin.product.update
     * @param Request $request
     * @param $id
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'short_description' => 'required|string',
            // 'regular_price' => 'required|numeric',
            // 'tax_rate' => 'nullable|numeric',
            // 'discount_price' => 'nullable|numeric',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif',
            'gallery_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif',
            'meta_title' => 'nullable|max:255',
            'meta_description' => 'nullable|max:500',
            'meta_keywords' => 'nullable|max:255',
            'video' => 'nullable|file|mimes:mp4,mov,avi',
            'pdf_file' => 'nullable|file|mimes:pdf'
        ], [
            'category_id.required' => 'Please select a category.',
            'category_id.exists' => 'The selected category does not exist.',
        ]);

        $data = $request->except('_token', 'gallery_images');
        $data['in_stock'] = $request->in_stock == "on" ? '1' : '0';
        $data['is_featured'] = $request->is_featured == "on" ? '1' : '0';
        // $data['price_includes_taxes'] = $request->price_includes_tax == "on" ? '1' : '0';

        $product = Product::find($id);
        $data['slug'] =  Str::slug($request->title);
        $data['en_slug'] =  Str::slug($request->en_title);
        $productOld = Product::where('id', $id)->first();

        if ($request->hasFile('video')) {
            $data['video'] = saveVideoFile($request->file('video'), 'product-videos', $productOld->video);
        }
        if ($request->hasFile('pdf_file')) {
            $data['pdf_file'] = saveCompressedPdf($request->file('pdf_file'), 'product-pdfs', $productOld->pdf_file);
        }
        if ($request->hasFile('en_video')) {
            $data['en_video'] = saveVideoFile($request->file('en_video'), 'product-videos', $productOld->en_video);
        }
        if ($request->hasFile('en_pdf_file')) {
            $data['en_pdf_file'] = saveCompressedPdf($request->file('en_pdf_file'), 'product-pdfs', $productOld->en_pdf_file);
        }

        $product->update($data);

        if ($request->hasFile('thumbnail')) {
            $thumbnail = $request->file('thumbnail')->store('temp');
            ProcessProductThumbnail::dispatch($thumbnail, $product->id, $productOld->thumbnail);
        }

        // if ($request->hasFile('pdf_file')) {
        //     $pdfFile = $request->file('pdf_file')->store('temp');
        //     ProcessProductFile::dispatch($pdfFile, $product->id, $productOld->pdf_file);
        // }


        // if ($request->hasFile('video')) {
        //     $videoFile = $request->file('video')->store('temp');
        //     ProcessProductVideo::dispatch($videoFile, $product->id, $productOld->video);
        // }

        if ($request->hasFile('gallery_images')) {

            $croppedImages = [];
            $originalImages = [];
            foreach ($request->file('gallery_images') as $image) {

                $originalName = $image->getClientOriginalName();
                if (str_starts_with($originalName, 'cropped_')) {
                    $croppedImages[] = $image->store('temp');
                } else {
                    $originalImages[] = $image->store('temp');
                }
            }

            ProcessProductGalleryImage::dispatch($croppedImages, $product->id);
            ProcessProductGalleryImage::dispatch($originalImages, $product->id, true);
        }

        return redirect()->route('catalog.admin.product')->with('success', 'Product updated successfully!');
    }

    /**
     * POST route for deleting a gallery image of a product.
     *
     * @method POST catalog/admin/product/{product}/gallery/{image}/delete
     * @param {product} The product from which the gallery image is being deleted.
     * @param {image} The image that will be deleted.
     *
     * @return \Illuminate\Http\RedirectResponse Redirects to the product edit page after deletion with a success or error message.
     */
    public function deleteGalleryImage(Product $product, ProductGallery $image)
    {
        if ($image->product_id !== $product->id) {
            return redirect()->route('catalog.admin.product')->with('error', 'Invalid image');
        }


        if ($image->image) {
            $imagePath = parse_url($image->image, PHP_URL_PATH);
            $absolutePath = public_path(ltrim($imagePath, '/'));
            if (file_exists($absolutePath)) {
                unlink($absolutePath);
            }
        }

        $image->delete();

        return redirect()->route('catalog.admin.product.edit', $product->id)
            ->with('success', 'Gallery image deleted successfully!');
    }

    /**
     * Remove the specified product from storage.
     *
     * @method DELETE
     * @url /catalog/admin/product/{product}
     * @name catalog.admin.product.destroy
     * @param $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        if ($product->thumbnail) {
            $imagePath = parse_url($product->thumbnail, PHP_URL_PATH);
            $absolutePath = public_path(ltrim($imagePath, '/'));
            if (file_exists($absolutePath)) {
                unlink($absolutePath);
            }
        }

        foreach ($product->gallery as $galleryImage) {

            if ($galleryImage->image) {
                $imagePath = parse_url($galleryImage->image, PHP_URL_PATH);
                $absolutePath = public_path(ltrim($imagePath, '/'));
                if (file_exists($absolutePath)) {
                    unlink($absolutePath);
                }
            }

            $galleryImage->delete();
        }

        if ($product->pdf_file && Storage::exists('public/' . $product->pdf_file)) {
            Storage::delete('public/' . $product->pdf_file);
        }

        if ($product->video && file_exists(public_path(parse_url($product->video, PHP_URL_PATH)))) {
            unlink(public_path(parse_url($product->video, PHP_URL_PATH)));
        }

        $product->delete();

        return response()->json(['message' => 'Product and its images have been deleted successfully!']);
    }


    /**
     * Store a new category.
     *
     * @method POST
     * @url /catalog/admin/product/categories/store
     * @name catalog.admin.product.categories.store
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function categoryStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'en_name' => 'required|string',
        ]);

        $category = Category::create([
            'name' => $validated['name'],
            'en_name' => $validated['en_name'],
        ]);

        return response()->json([
            'success' => true,
            'data' => $category,
            'message' => 'Category added successfully!',
        ]);
    }

    /**
     * Import products from an uploaded Excel file.
     *
     * @method POST /catalog/admin/product/import
     * @param \Illuminate\Http\Request $request The incoming HTTP request containing the file.
     * @return \Illuminate\Http\RedirectResponse Redirects back to the product list or returns an error.
     */
    public function import(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'file' => 'required|file|mimes:xlsx,csv,xlsm,xlsb,xltx,xltx,xls,xlt,xls,xml,xml,xlam,xla,xlw,xlr',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }
        try {
            Excel::import(new ProductImport, $request->file('file'));
            return response()->json(['success' => true, 'message' => 'Products imported successfully!']);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while importing: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Download a demo product file.
     *
     * @method GET /catalog/admin/product/demo/download
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse A response to trigger the file download.
     */

    public function demoDownload()
    {
        try {
            $filePath = public_path('demo/products_demo.xlsx');
            return response()->download($filePath, 'products_demo.xlsx');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Update the priority of a product.
     *
     * @method POST /catalog/admin/products/update-priority
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
     */
    public function updatePriority(Request $request)
    {
        try {
            $request->validate([
                'id' => 'required|exists:products,id',
                'visible_priority_no' => 'required|integer|min:0',
            ]);

            $product = Product::find($request->id);
            $product->visible_priority_no = $request->visible_priority_no;
            $product->save();

            return response()->json(['success' => true, 'message' => 'Priority updated successfully!']);
        } catch (Exception $e) {
            Log::info("error" . $e->getMessage());
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Toggle product featured status.
     *
     * @method POST /catalog/admin/products/toggle-featured
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function toggleFeatured(Request $request)
    {
        try {
            $request->validate([
                'id' => 'required|exists:products,id',
                'is_featured' => 'required|boolean',
            ]);

            $product = Product::findOrFail($request->id);
            $product->is_featured = $request->is_featured;
            $product->save();

            return response()->json(['success' => true, 'message' => 'Product featured status updated successfully!']);
        } catch (Exception $e) {
            Log::error("Error updating featured status: " . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to update featured status.'], 500);
        }
    }
}
