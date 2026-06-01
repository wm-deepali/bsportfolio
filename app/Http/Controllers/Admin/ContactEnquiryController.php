<?php

namespace App\Http\Controllers\Admin;

use App\Exports\ContactEnquiriesExport;
use App\Http\Controllers\Controller;
use App\Models\ContactEnquiry;
use Maatwebsite\Excel\Facades\Excel;

class ContactEnquiryController extends Controller
{
    public function index()
    {
        $enquiries = ContactEnquiry::latest()->get();

        return view(
            'admin.contact-enquiries.index',
            compact('enquiries')
        );
    }

    public function show($id)
    {
        $enquiry = ContactEnquiry::findOrFail($id);

        return view(
            'admin.contact-enquiries.show',
            compact('enquiry')
        );
    }

    public function destroy($id)
    {
        ContactEnquiry::findOrFail($id)->delete();

        return response()->json([
            'status' => true,
            'message' => 'Contact enquiry deleted successfully.'
        ]);
    }

    public function export()
    {
        return Excel::download(
            new ContactEnquiriesExport(),
            'contact-enquiries.xlsx'
        );
    }
}