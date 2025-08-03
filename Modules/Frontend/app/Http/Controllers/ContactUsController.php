<?php

namespace Modules\Frontend\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Mail\ContactUsEmail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use CodeHunger\Admin\ContactUs\Models\ContactUs;

class ContactUsController extends Controller
{

    /**
     * Display the contact page.
     *
     * @method GET /contact
     * contact.page
     * @param void
     * @return \Illuminate\Contracts\View\View
     */
    public function contactPage()
    {
        seo()->setTitle(getTranslatedConfig('home_meta_title', 'en_home_meta_title'))
            ->setDescription(getTranslatedConfig('home_meta_description', 'en_home_meta_description'))
            ->setKeywords(getTranslatedConfig('home_meta_keywords', 'en_home_meta_keywords'));

        return view('frontend::contact.contact',);
    }


    /**
     * Store a newly created contact message in storage and send an email.
     *
     * @method POST /contact-us/store
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'first_name' => 'required|string|max:100',
                'last_name' => 'required|string|max:100',
                'email' => 'required|email|max:100',
                'subject' => 'required|string|max:255',
                'message' => 'required|string|max:500',
            ]);

            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }

            $contact = ContactUs::create($request->all());

            Mail::to(env('MAIL_FROM_ADDRESS'))->send(new ContactUsEmail($contact));

            return response()->json(['success' => 'Your message has been sent successfully!']);
        } catch (Exception $e) {
            Log::error('Error storing ContactUs store : ' . $e->getMessage(), ['exception' => $e]);
            if ($request->ajax()) {
                return response()->json(['error' => 'Something went wrong. Please try again.'], 500);
            }
            return back()->with('error', 'Something went wrong. Please try again.');
        }
    }
}
