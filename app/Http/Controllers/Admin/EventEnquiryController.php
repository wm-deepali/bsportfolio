<?php

namespace App\Http\Controllers\Admin;

use App\Exports\EventEnquiriesExport;
use App\Http\Controllers\Controller;
use App\Models\EventEnquiry;
use Maatwebsite\Excel\Facades\Excel;

class EventEnquiryController extends Controller
{
    public function index()
    {
        $enquiries = EventEnquiry::with('event')
            ->latest()
            ->get();

        return view(
            'admin.event-enquiries.index',
            compact('enquiries')
        );
    }

    public function show($id)
    {
        $enquiry = EventEnquiry::with('event')
            ->findOrFail($id);

        return view(
            'admin.event-enquiries.show',
            compact('enquiry')
        );
    }

    public function destroy($id)
    {
        EventEnquiry::findOrFail($id)->delete();

        return response()->json([
            'status' => true,
            'message' => 'Event enquiry deleted successfully.'
        ]);
    }

    public function export()
    {
        return Excel::download(
            new EventEnquiriesExport(),
            'event-enquiries.xlsx'
        );
    }
}