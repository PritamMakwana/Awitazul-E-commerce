<?php

namespace CodeHunger\Admin\Quiz\Http\Controllers;

use Exception;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use CodeHunger\Admin\Quiz\Models\Quiz;
use Yajra\DataTables\Facades\DataTables;

class QuizAdminController extends Controller
{
    /**
     * Display a listing of the quizzes.
     *
     * @method GET /admin/quiz
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\View\View|\Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $quizzes = Quiz::select(['id', 'zipcode', 'question_1', 'answer_1', 'created_at']);

                return DataTables::of($quizzes)
                    ->editColumn('question_1', fn($quiz) => Str::limit($quiz->question_1, 30))
                    ->editColumn('answer_1', fn($quiz) => Str::limit($quiz->answer_1, 30))
                    ->editColumn('created_at', function ($quiz) {
                        return  $quiz->created_at->diffForHumans() . ' - ' . $quiz->created_at->format('d M Y, h:i A');
                    })
                    ->addColumn('actions', function ($quiz) {
                        return '<a class="btn btn-warning btn-sm" href="' . route('admin.quiz.view', $quiz->id) . '">
                                <i class="fas fa-eye fa-fw" title="View Quiz"></i>
                            </a>
                            <button class="delete-quiz btn btn-danger btn-sm" data-id="' . $quiz->id . '">
                                <i class="fas fa-trash-alt fa-fw" title="Delete Quiz"></i>
                            </button>';
                    })
                    ->rawColumns(['actions'])
                    ->make(true);
            }

            return view('quiz::quiz.index');
        } catch (Exception $e) {
            Log::error('Error fetching quizzes: ' . $e->getMessage());
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Show a single quiz.
     *
     * @method GET /admin/quiz/{quiz}/view
     * @param \CodeHunger\Admin\Quiz\Models\Quiz $quiz
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function view(Quiz $quiz)
    {
        try {
            return view('quiz::quiz.view', compact('quiz'));
        } catch (Exception $e) {
            Log::error('Error viewing quiz: ' . $e->getMessage());
            return redirect()->back()->with('error', $e->getMessage());
        }
    }


    /**
     * Delete a quiz entry.
     *
     * @method GET /admin/quiz/delete/{id}
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        try {
            $quiz = Quiz::findOrFail($id);
            $quiz->delete();
            return response()->json(['message' => 'Quiz has been deleted successfully!']);
        } catch (Exception $e) {
            Log::error('Error deleting quiz: ' . $e->getMessage());
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }
}
