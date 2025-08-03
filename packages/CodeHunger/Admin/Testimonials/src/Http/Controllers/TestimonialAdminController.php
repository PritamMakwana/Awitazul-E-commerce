<?php

namespace CodeHunger\Admin\Testimonials\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;
use CodeHunger\Admin\Testimonials\Models\Testimonial;

class TestimonialAdminController extends Controller
{

    /**
     * Display a listing of testimonials.
     *
     * @method GET  /admin/testimonials
     * @param void
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $testimonials = Testimonial::select(['id', 'image', 'name', 'city', 'message', 'created_at']);

                return DataTables::of($testimonials)
                    ->editColumn('image', function ($testimonial) {
                        return $testimonial->image
                            ? '<img src="' . asset($testimonial->image) . '" height="50" width="50" class="rounded-circle"/>'
                            : 'No Image';
                    })
                    ->editColumn('message', function ($testimonial) {
                        return \Illuminate\Support\Str::limit($testimonial->message, 30, '...');
                    })
                    ->addColumn('actions', function ($testimonial) {
                        return '<a class="btn btn-primary btn-sm" href="' . route('admin.testimonials.edit', $testimonial->id) . '">
                                    <i class="fas fa-edit fa-fw" title="Editar"></i>
                                </a>
                                <button class="delete-testimonial btn btn-danger btn-sm" data-id="' . $testimonial->id . '">
                                    <i class="fas fa-times fa-fw" title="Eliminar"></i>
                                </button>';
                    })
                    ->rawColumns(['image', 'actions'])
                    ->make(true);
            }

            return view('testimonials::testimonials.index');
        } catch (Exception $e) {
            return redirect()->back()->with('error',  $e->getMessage());
        }
    }

    /**
     * Show the form for creating a new testimonial.
     *
     * @method GET /admin/testimonials/create
     * @param void
     * @return \Illuminate\View\View
     */
    public function create()
    {
        try {
            return view('testimonials::testimonials.create');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Store a newly created testimonial in the database.
     *
     * @method POST /admin/testimonials/store
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'city' => 'nullable|string',
            'message' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif',
        ]);
        try {
            $data = $request->all();

            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imagePath = saveImage($image, 'testimonial-image');
                $data['image'] = $imagePath;
            }

            Testimonial::Create($data);

            return redirect()->route('admin.testimonials')->with('success', 'Testimonials created successfully!');
        } catch (Exception $e) {
            return redirect()->back()->with('error' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing a specific testimonial.
     *
     * @method GET /admin/testimonials/{testimonial}/edit
     * @param Testimonial $testimonial
     * @return \Illuminate\View\View
     */
    public function edit(Testimonial $testimonial)
    {
        try {
            return view('testimonials::testimonials.edit', compact('testimonial'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Update the specified testimonial in the database.
     *
     * @method POST /admin/testimonials/{testimonial}
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {

        $request->validate([
            'name' => 'required|string',
            'city' => 'nullable|string',
            'message' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif',
        ]);
        try {
            $data = $request->all();

            $testimonial = Testimonial::find($id);

            if ($request->hasFile('image')) {
                if ($testimonial->image) {
                    $imagePath = parse_url($testimonial->image, PHP_URL_PATH);
                    $absolutePath = public_path(ltrim($imagePath, '/'));

                    if (file_exists($absolutePath)) {
                        unlink($absolutePath);
                    }
                }
                $image = $request->file('image');
                $imagePath = saveImage($image, 'testimonial-image');
                $data['image'] = $imagePath;
            }

            $testimonial->update($data);

            return redirect()->route('admin.testimonials')->with('success', 'Testimonial updated successfully!');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Remove the specified testimonial and its associated image.
     *
     * @method GET /admin/testimonials/delete/{id}
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        try {
            $testimonial = Testimonial::findOrFail($id);

            if ($testimonial->image) {
                $imagePath = parse_url($testimonial->image, PHP_URL_PATH);
                $absolutePath = public_path(ltrim($imagePath, '/'));

                if (file_exists($absolutePath)) {
                    unlink($absolutePath);
                }
            }
            $testimonial->delete();
            return response()->json(['message' => 'Testimonial and its images have been deleted successfully!']);
        } catch (Exception $e) {
            return redirect()->back()->with('error',  $e->getMessage());
        }
    }
}
