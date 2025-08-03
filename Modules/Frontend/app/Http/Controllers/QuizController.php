<?php

namespace Modules\Frontend\Http\Controllers;

use Exception;
use App\Mail\ContactUsEmail;
use Illuminate\Http\Request;
use App\Mail\QuizSubmissionEmail;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use CodeHunger\Admin\Quiz\Models\Quiz;
use Illuminate\Support\Facades\Validator;
use CodeHunger\Admin\ContactUs\Models\ContactUs;

class QuizController extends Controller
{

    /**
     * Display the quiz form to users.
     *
     * @method GET /quiz
     * @return \Illuminate\View\View
     */
    public function index()
    {
        seo()->setTitle(getTranslatedConfig('home_meta_title', 'en_home_meta_title'))
            ->setDescription(getTranslatedConfig('home_meta_description', 'en_home_meta_description'))
            ->setKeywords(getTranslatedConfig('home_meta_keywords', 'en_home_meta_keywords'));

        return view('frontend::quiz.index');
    }

    /**
     * Store a newly created quiz submission in storage.
     *
     * @method POST /quiz/store
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'answer_1' => 'nullable|string',
            'answer_2' => 'nullable|string',
            'answer_3' => 'nullable|string',
            'link' => 'nullable|string',
        ]);

        $quiz = Quiz::create([
            'zipcode' => '-',
            'answer_1' => $validated['answer_1'] ?? '-',
            'question_1' => '¿El agua que usted consume en casa es filtrada, del grifo o la compra? /  The water that you consume at home is buy or filtered?',
            'answer_2' => $validated['answer_2'] ?? '-',
            'question_2' => 'El agua que usted consume en casa presenta alguna de estas características: / The water that you consume at home has one of these characteristics: ',
            'answer_3' => $validated['answer_3'] ?? '-',
            'question_3' => 'Por favor, díganos la zona donde vive y su código postal? / Please tell us the area where you live and your zip code ?',
            'link' => $validated['link'] ?? '-',
        ]);

        Mail::to(env('MAIL_FROM_ADDRESS'))->send(new QuizSubmissionEmail($quiz));

        return response()->json(['success' => true]);
    }
}
