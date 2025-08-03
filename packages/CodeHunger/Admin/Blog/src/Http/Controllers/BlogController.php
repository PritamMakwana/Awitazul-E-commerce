<?php

namespace CodeHunger\Admin\Blog\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use CodeHunger\Admin\Blog\Models\Blog;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;
use CodeHunger\Admin\Blog\Models\BlogSeo;
use CodeHunger\Admin\Blog\Models\BlogCategory;
use CodeHunger\Admin\Blog\Models\BlogBlogCategory;

class BlogController extends Controller
{

    /**
     * Display a listing of the blogs.
     *
     * @method GET  /admin/blogs
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $blogs = Blog::select(['id', 'featured_image', 'slug', 'title', 'is_published', 'publish_date', 'created_at']);

                return DataTables::of($blogs)
                    ->addColumn('featured_image', function ($blog) {
                        if ($blog->featured_image) {
                            return '<img src="' . $blog->featured_image . '" width="50" height="50">';
                        } else {
                            return '-';
                        }
                    })
                    ->addColumn('is_published', function ($blog) {
                        return $blog->is_published == 'true'
                            ? '<i class="fas fa-check" style="color: green;"></i>'
                            : '<i class="fas fa-times" style="color: red;"></i>';
                    })
                    ->addColumn('created_at', function ($blog) {
                        return $blog->created_at ? $blog->created_at->format('Y-m-d : H:i A') : '-';
                    })
                    ->addColumn('action', function ($blog) {
                        return '<a class="btn btn-warning btn-sm m-1" target="_blank" href="' . route('blog.details', $blog->slug) . '">
                                    <i class="fas fa-eye fa-fw" title="Ver"></i>
                                </a>
                                <a class="btn btn-primary btn-sm m-1" href="' . route('admin.blogs.edit', $blog->id) . '">
                                    <i class="fas fa-edit fa-fw" title="Editar"></i>
                                </a>
                                <button class="delete-blog btn btn-danger btn-sm m-1" data-id="' . $blog->id . '">
                                    <i class="fas fa-times fa-fw" title="Eliminar"></i>
                                </button>';
                    })
                    ->rawColumns(['featured_image', 'is_published', 'action'])
                    ->make(true);
            }

            return view('blog::blog.index');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Show the form for creating a new blog.
     *
     * @method GET /admin/blogs/create
     * @return \Illuminate\View\View
     */
    public function create()
    {
        try {
            $categories = BlogCategory::all();
            return view('blog::blog.add', compact('categories'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Store a newly created blog in the database.
     *
     * @method POST /admin/blogs
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {

        $request->validate([
            'title' => 'required|string|unique:blogs,title',
            'content' => 'required',
            'featured_image' => 'required|image',
            'category_id' => 'required|array',
            'category_id.*' => 'exists:blog_categories,id',
            'is_published' => 'nullable|in:true',
            'publish_date' => 'required|date',
            'seo_title' => 'nullable|string',
            'seo_description' => 'nullable|string',
            'seo_keywords' => 'nullable|string',
        ], [
            'title.required' => 'El título del blog es obligatorio.',
            'title.unique' => 'El título del blog ya ha sido utilizado.',
            'featured_image.required' => 'Se requiere una imagen destacada.',
            'featured_image.image' => 'El archivo debe ser una imagen válida.',
        ]);

        $blogData = [
            'title' => $request->title,
            'content' => $request->content,
            'en_title' => $request->en_title,
            'en_content' => $request->en_content,
            'is_published' => $request->is_published === 'true' ? 'true' : 'false',
            'publish_date' => $request->publish_date,
            'user_id' => auth()->id(),
        ];

        try {
            DB::beginTransaction();

            if ($request->hasFile('featured_image')) {
                $blogData['featured_image'] = saveImageLive($request->file('featured_image'), 'featured-image');
            }
            $blog = Blog::create($blogData);

            $blog->categories()->sync($request->category_id);

            BlogSeo::create([
                'blog_id' => $blog->id,
                'title' => $request->seo_title ?? '',
                'description' => $request->seo_description ?? '',
                'keywords' => $request->seo_keywords ?? '',
                'en_title' => $request->en_seo_title ?? '',
                'en_description' => $request->en_seo_description ?? '',
                'en_keywords' => $request->en_seo_keywords ?? ''
            ]);

            DB::commit();

            return redirect()->route('admin.blogs.index')->with('success', 'Blog añadido con éxito.');
        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Ocurrió un error: ' . $e->getMessage());
        }
    }

    /**
     * Handle the upload of an image for blog content.
     *
     * @method POST /admin/blogs/image-upload
     * @param \Illuminate\Http\Request $request The HTTP request containing the image file to be uploaded.
     * @return \Illuminate\Http\JsonResponse Returns a JSON response with the URL of the uploaded image on success or an error message on failure.
     */
    public function imageUpload(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif',
        ]);
        if ($request->hasFile('image')) {
            $path = uploadImage($request->file('image'), 'blog-content-image');
            return response()->json(['url' => asset('storage/' . $path)]);
        }
        return response()->json(['error' => 'La carga de la imagen falló'], 422);
    }

    /**
     * Show the form for editing the specified blog.
     *
     * @method GET /admin/blogs/{id}/edit
     * @param int $id
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function edit($id)
    {
        try {
            $blog = Blog::findOrFail($id);
            $selectedCategory = BlogBlogCategory::where('blog_id', $blog->id)->first();
            $categories = BlogCategory::all();
            return view('blog::blog.edit', compact('blog', 'categories', 'selectedCategory'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }


    /**
     * Update the specified blog in the database.
     *
     * @method PUT /admin/blogs/{id}
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|unique:blogs,title,' . $id,
            'content' => 'required',
            'featured_image' => 'nullable|image',
            'category_id' => 'required|array',
            'category_id.*' => 'exists:blog_categories,id',
            'is_published' => 'nullable|in:true',
            'publish_date' => 'required|date',
            'seo_title' => 'nullable|string',
            'seo_description' => 'nullable|string',
            'seo_keywords' => 'nullable|string',
        ]);

        try {

            DB::beginTransaction();
            $blog = Blog::findOrFail($id);
            // edit add time content old image delete
            $oldContent = $blog->content;
            $newContent = $request->input('content');
            preg_match_all('/<img[^>]+src="([^">]+)"/', $oldContent, $oldImageMatches);
            preg_match_all('/<img[^>]+src="([^">]+)"/', $newContent, $newImageMatches);
            $oldImages = $oldImageMatches[1] ?? [];
            $newImages = $newImageMatches[1] ?? [];
            $oldImages = array_filter($oldImages, fn($src) => !str_starts_with($src, 'data:image/'));
            $newImages = array_filter($newImages, fn($src) => !str_starts_with($src, 'data:image/'));
            $removedImages = array_diff($oldImages, $newImages);
            foreach ($removedImages as $removedImage) {
                $relativePath = str_replace(url('storage') . '/', '', $removedImage);
                uploadImageRemove($relativePath);
            }
            // end edit add time content old image delete
            $blogData = [
                'title' => $request->title,
                'content' => $request->content,
                'en_title' => $request->en_title,
                'en_content' => $request->en_content,
                'is_published' => $request->is_published === 'true' ? 'true' : 'false',
                'publish_date' => $request->publish_date,
            ];

            if ($request->hasFile('featured_image')) {
                $blogData['featured_image'] = saveImageLive($request->file('featured_image'), 'featured-image', $blog->featured_image);
            }

            $blog->update($blogData);

            $blog->categories()->sync($request->category_id);

            BlogSeo::updateOrCreate(
                ['blog_id' => $blog->id],
                [
                    'title' => $request->seo_title,
                    'description' => $request->seo_description,
                    'keywords' => $request->seo_keywords,
                    'en_title' => $request->en_seo_title ?? '',
                    'en_description' => $request->en_seo_description ?? '',
                    'en_keywords' => $request->en_seo_keywords ?? ''
                ]
            );

            DB::commit();

            return redirect()->route('admin.blogs.index')->with('success', 'Blog actualizado con éxito.');
        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Ocurrió un error: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified blog from the database.
     *
     * @method DELETE /admin/blogs/{id}
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            $blog = Blog::findOrFail($id);

            // edit images delete
            $oldContent = $blog->content;
            preg_match_all('/<img[^>]+src="([^">]+)"/', $oldContent, $oldImageMatches);
            $oldImages = $oldImageMatches[1] ?? [];
            foreach ($oldImages as $removedImage) {
                $relativePath = str_replace(url('storage') . '/', '', $removedImage);
                uploadImageRemove($relativePath);
            }
            // end edit images delete

            removeImageLive($blog->featured_image);

            $blog->categories()->detach();
            $blog->seo()->delete();
            $blog->delete();
            DB::commit();
            return response()->json(['message' => 'Blog eliminado con éxito.']);
        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Ocurrió un error: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified blog details.
     *
     * @method GET /admin/blogs/{id}/show
     * @param int $id
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function show($id)
    {
        try {
            $blog = Blog::with(['categories', 'seo'])->findOrFail($id);
            return view('blog::blog.view', compact('blog'));
        } catch (Exception $e) {
            return redirect()->route('admin.blogs.index')->with('error', 'Blog no encontrado o ocurrió un error.');
        }
    }
}
