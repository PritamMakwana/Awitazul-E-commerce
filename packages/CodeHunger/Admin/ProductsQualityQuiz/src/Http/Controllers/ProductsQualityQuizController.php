<?php

namespace CodeHunger\Admin\ProductsQualityQuiz\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;
use CodeHunger\Admin\ProductsQualityQuiz\Models\Comment;
use CodeHunger\Admin\Testimonials\Models\Testimonial;

class ProductsQualityQuizController extends Controller
{
    /**
     * Display a listing of the comments.
     *
     * @method GET /admin/comments
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $comments = Comment::with('product')->select(['id', 'product_id', 'name', 'email', 'subject', 'status', 'created_at']);

                return DataTables::of($comments)
                    ->addColumn('product_name', function ($comment) {
                        return $comment->product ? $comment->product->title : '-';
                    })
                    ->editColumn('subject', function ($comment) {
                        return ucfirst($comment->subject);
                    })
                    ->editColumn('status', function ($comment) {
                        $statusClass = match ($comment->status) {
                            'pending' => 'bg-warning',
                            'approved' => 'bg-success',
                            'rejected' => 'bg-danger',
                            default => 'bg-secondary',
                        };

                        return '<span class="badge ' . $statusClass . '">' . ucfirst($comment->status) . '</span>';
                    })
                    ->addColumn('actions', function ($comment) {
                        return '<a class="btn btn-primary btn-sm" href="' . route('admin.comments.edit', $comment->id) . '">
                                    <i class="fas fa-edit fa-fw" title="Editar"></i>
                                </a>
                                <button class="delete-comment btn btn-danger btn-sm" data-id="' . $comment->id . '">
                                    <i class="fas fa-trash-alt fa-fw" title="Eliminar"></i>
                                </button>';
                    })
                    ->rawColumns(['status', 'actions'])
                    ->make(true);
            }

            return view('comments::comments.index');
        } catch (Exception $e) {
            return redirect()->back()->with('error',  $e->getMessage());
        }
    }

    /**
     * Show the form for editing a specific comment.
     *
     * @method GET /admin/comments/{comment}/edit
     * @param Comment $comment
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function edit(Comment $comment)
    {
        try {
            return view('comments::comments.edit', compact('comment'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Update the specified comment status.
     *
     * @method POST /admin/comments/{comment}
     * @param Request $request
     * @param Comment $comment
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Comment $comment)
    {
        try {
            $request->validate([
                'status' => 'required|in:pending,approved,rejected',
            ]);
            $comment->update([
                'status' => $request->status,
            ]);
            return redirect()->back()->with('success', 'Comment status updated successfully!');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Remove the specified comment.
     *
     * @method GET /admin/comments/delete/{id}
     * @param int $id
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        try {
            $comment = Comment::findOrFail($id);
            $comment->delete();
            return response()->json(['message' => 'Comment have been deleted successfully!']);
        } catch (Exception $e) {
            return redirect()->back()->with('error',  $e->getMessage());
        }
    }

    /**
     * Convert a comment to a testimonial.
     *
     * @method POST /admin/comments/{comment}/convert-to-testimonial
     * @param \App\Models\Comment $comment
     * @return \Illuminate\Http\JsonResponse
     */
    public function convertToTestimonial(Comment $comment)
    {
        try {

            $testimonial = Testimonial::create([
                'image' => 'https://cdn-icons-png.flaticon.com/512/1177/1177568.png',
                'name' => $comment->name,
                'message' => $comment->message,
            ]);

            return response()->json([
                'message' => 'Comentario convertido a testimonio exitosamente!',
                'testimonial' => $testimonial
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 400);
        }
    }
}
