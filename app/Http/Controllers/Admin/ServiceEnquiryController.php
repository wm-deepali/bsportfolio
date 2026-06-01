<?php

namespace App\Http\Controllers\Admin;

use App\Exports\ServiceEnquiriesExport;
use App\Http\Controllers\Controller;
use App\Models\ServiceEnquiry;
use Maatwebsite\Excel\Facades\Excel;

class ServiceEnquiryController extends Controller
{
    public function index()
    {
        $enquiries = ServiceEnquiry::with('service')
            ->latest()
            ->get();

        return view(
            'admin.service-enquiries.index',
            compact('enquiries')
        );
    }

    public function show($id)
    {
        $enquiry = ServiceEnquiry::with('service')
            ->findOrFail($id);

        return view(
            'admin.service-enquiries.show',
            compact('enquiry')
        );
    }

    public function destroy($id)
    {
        $enquiry = ServiceEnquiry::findOrFail($id);

        $enquiry->delete();

        return response()->json([
            'status' => true,
            'message' => 'Enquiry deleted successfully.'
        ]);
    }

    public function export()
    {
        return Excel::download(
            new ServiceEnquiriesExport(),
            'service-enquiries.xlsx'
        );
    }
}