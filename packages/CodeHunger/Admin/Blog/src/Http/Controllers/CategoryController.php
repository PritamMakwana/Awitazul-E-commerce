<?php

namespace CodeHunger\Admin\Blog\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Yajra\DataTables\Facades\DataTables;
use CodeHunger\Admin\Blog\Models\BlogCategory;

class CategoryController extends Controller
{

    /**
     * Display a listing of blog categories.
     *
     * @method GET /admin/blogs/categories
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $categories = BlogCategory::select(['id', 'name', 'created_at']);

                return DataTables::of($categories)
                    ->addColumn('created_at', function ($category) {
                        return $category->created_at ? $category->created_at->format('Y-m-d') : '-';
                    })
                    ->addColumn('edit', function ($category) {
                        return '<a class="btn btn-primary btn-sm" href="' . route('admin.blogs.categories.edit', $category->id) . '">
                                    <i class="fas fa-edit fa-fw" title="Edit"></i>
                                </a>';
                    })
                    ->addColumn('delete', function ($category) {
                        return '<button class="delete-category btn btn-danger btn-sm" data-id="' . $category->id . '">
                                    <i class="fas fa-times fa-fw" title="Delete"></i>
                                </button>';
                    })
                    ->rawColumns(['edit', 'delete'])
                    ->make(true);
            }

            return view('blog::categories.index');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Show the form to create a new category.
     *
     * @method GET /admin/blogs/categories/create
     * @return \Illuminate\View\View
     */
    public function create()
    {
        try {
            return view('blog::categories.add');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Store a newly created category in the database.
     *
     * @method POST /admin/blogs/categories
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:blog_categories,name',
            'en_name' => 'required|string',
            'user_id' => 'nullable|exists:users,id',
        ], [
            'name.required' => 'El nombre de la categoría es obligatorio.',
            'name.unique' => 'El nombre de la categoría ya ha sido tomado.',
        ]);

        try {
            BlogCategory::create([
                'name' => $request->name,
                'en_name' => $request->en_name,
                'user_id' => auth()->id(),
            ]);

            return redirect()->route('admin.blogs.categories.index')->with('message', '¡Categoría creada con éxito!');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Show the form for editing an existing category.
     *
     * @method GET /admin/blogs/categories/{id}/edit
     * @param int $id
     * @return \Illuminate\View\View
     */
    public function edit($id)
    {
        try {
            $category = BlogCategory::findOrFail($id);
            return view('blog::categories.edit', compact('category'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Update an existing category in the database.
     *
     * @method PUT /admin/blogs/categories/{id}
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        $category = BlogCategory::findOrFail($id);

        $request->validate([
            'name' => 'required|string|unique:blog_categories,name,' . $id,
            'en_name' => 'required|string',
            'user_id' => 'nullable|exists:users,id',
        ], [
            'name.required' => 'El nombre de la categoría es obligatorio.',
            'name.unique' => 'El nombre de la categoría ya ha sido tomado.',
        ]);

        try {
            $category->update([
                'name' => $request->name,
                'en_name' => $request->en_name,
                'user_id' => $request->user_id,
            ]);

            return redirect()->route('admin.blogs.categories.index')->with('message', '¡Categoría actualizada con éxito!');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Delete an existing category from the database.
     *
     * @method GET /admin/blogs/categories/delete/{id}
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        try {
            $category = BlogCategory::findOrFail($id);
            $category->delete();
            return response()->json(['message' => '¡Categoría de blog eliminada con éxito!']);
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
