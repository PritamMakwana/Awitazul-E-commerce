<?php

namespace CodeHunger\Admin\ContactUs\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;
use CodeHunger\Admin\ContactUs\Models\ContactUs;

class ContactUsAdminController extends Controller
{

    /**
     * Display a listing of contact data.
     *
     * @method GET  /admin/contact-us
     * @param void
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $contacts = ContactUs::select(['id', 'first_name', 'last_name', 'email', 'subject', 'message', 'created_at']);

                return DataTables::of($contacts)
                    ->addColumn('full_name', function ($contact) {
                        return $contact->first_name . ' ' . $contact->last_name;
                    })
                    ->editColumn('subject', function ($contact) {
                        return \Illuminate\Support\Str::limit($contact->subject, 30, '...');
                    })
                    ->editColumn('message', function ($contact) {
                        return \Illuminate\Support\Str::limit($contact->message, 30, '...');
                    })
                    ->addColumn('actions', function ($contact) {
                        return '<a class="btn btn-warning btn-sm" href="' . route('admin.contact-us.view', $contact->id) . '">
                                    <i class="fas fa-eye fa-fw" title="View Contact"></i>
                                </a>
                                <button class="delete-contact-us btn btn-danger btn-sm" data-id="' . $contact->id . '">
                                    <i class="fas fa-trash-alt fa-fw" title="Delete Contact Us"></i>
                                </button>';
                    })
                    ->rawColumns(['actions'])
                    ->make(true);
            }

            return view('contact-us::contact-us.index');
        } catch (Exception $e) {
            Log::error('Error fetching contact us: ' . $e->getMessage());
            return redirect()->back()->with('error',  $e->getMessage());
        }
    }

    /**
     * Remove the specified contact.
     *
     * @method GET /admin/contact-us/delete/{id}
     * @param int $id
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        try {
            $contactUs = ContactUs::findOrFail($id);
            $contactUs->delete();
            return response()->json(['message' => 'Contact have been deleted successfully!']);
        } catch (Exception $e) {
            Log::error('Error fetching contact us destroy : ' . $e->getMessage());
            return redirect()->back()->with('error',  $e->getMessage());
        }
    }

    /**
     * Show the form for editing a specific comment.
     *
     * @method GET /admin/contact-us/{contact}/view
     * @param ContactUs $contact
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function view(ContactUs $contact)
    {
        try {
            return view('contact-us::contact-us.view', compact('contact'));
        } catch (Exception $e) {
            Log::error('Error fetching edit contact us: ' . $e->getMessage());
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
