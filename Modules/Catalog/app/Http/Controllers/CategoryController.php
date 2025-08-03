<?php

namespace Modules\Catalog\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Modules\Catalog\Models\Category;
use Illuminate\Http\RedirectResponse;
use Yajra\DataTables\Facades\DataTables;

class CategoryController extends Controller
{

    /**
     * Display a listing of categories.
     *
     * @method GET
     * @url /catalog/admin/category
     * @name catalog.admin.category
     * @description Show the list of all categories in the catalog.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $categories = Category::select(['id', 'name', 'visible_priority_no']);

                // Apply sorting by visible_priority_no
                $orderBy = $request->get('order_by', 'asc'); // Default to ascending
                $categories->orderBy('visible_priority_no', $orderBy);

                return DataTables::of($categories)
                    ->addColumn('visible_priority_no', function ($category) {
                        return $category->visible_priority_no;
                    })
                    ->addColumn('action', function ($category) {
                        return '<a class="edit-category btn btn-primary btn-sm" href="javascript:void(0)" data-id="' . $category->id . '">
                                    <i class="fa fa-fw fa-edit" title="Editar Categoría"></i>
                                </a>
                                <a class="delete-record btn btn-danger btn-sm" href="javascript:void(0)" data-id="' . $category->id . '">
                                    <i class="fa fa-fw fa-trash" title="Eliminar categoría"></i>
                                </a>';
                    })
                    ->rawColumns(['visible_priority_no', 'action'])
                    ->make(true);
            }

            return view('catalog::catalog.category.index');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Store a newly created category.
     *
     * @method POST
     * @url /catalog/admin/category/store
     * @name catalog.admin.category.store
     * @description Handle storing a new category in the database.
     */
    public function store(Request $request): RedirectResponse
    {
        try {
            $request->validate([
                'category' => 'required|string',
                'en_category' => 'required|string',
            ]);

            $data = [
                'name' => $request->category,
                'en_name' => $request->en_category,
            ];
            Category::create($data);
            return redirect()->route('catalog.admin.category')->with('success', 'Category Added successfully.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified category.
     *
     * @method GET
     * @url /catalog/admin/category/edit/{id}
     * @name catalog.admin.category.edit
     * @description Display the form for editing an existing category.
     */
    public function edit($id)
    {
        try {
            $category = Category::findOrFail($id);
            return $category;
        } catch (Exception $e) {
            return redirect()->route('catalog.admin.category')->with('error', $e->getMessage());
        }
    }

    /**
     * Update the specified category in the database.
     *
     * @method POST
     * @url /catalog/admin/category/update
     * @name catalog.admin.category.update
     * @description Handle updating an existing category in the database.
     */
    public function update(Request $request): RedirectResponse
    {
        try {
            $request->validate([
                'id' => 'required|string',
                'category' => 'required|string',
                'en_category' => 'required|string',
            ]);

            $category = Category::findOrFail($request->id);
            $data = [
                'name' => $request->category,
                'en_name' => $request->en_category,
            ];

            $category->update($data);

            return redirect()->route('catalog.admin.category')->with('success', 'Category Updated successfully.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Remove the specified category from the database.
     *
     * @method GET
     * @url /catalog/admin/category/delete/{id}
     * @name catalog.admin.category.delete
     * @description Handle the deletion of a category.
     */
    public function destroy($id)
    {
        try {
            $category = Category::findOrFail($id);
            $category->delete();
            return response()->json(['success' => 'Category deleted successfully.']);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['error' => 'Category not found.'], 404);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Update the priority number of a category.
     *
     * @method POST /catalog/admin/category/update-priority
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updatePriority(Request $request)
    {
        try {
            $category = Category::find($request->id);
            if ($category) {
                $category->visible_priority_no = $request->priority_no;
                $category->save();
                return response()->json(['success' => true, 'message' => 'Priority updated successfully']);
            }
            return response()->json(['success' => false, 'message' => 'Category not found']);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }
}
