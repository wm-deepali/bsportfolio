<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CallbackEnquiry;
use App\Exports\CallbackEnquiriesExport;
use Maatwebsite\Excel\Facades\Excel;

class CallbackEnquiryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $enquiries = CallbackEnquiry::latest()->paginate(20);

        return view(
            'admin.callback-enquiries.index',
            compact('enquiries')
        );
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $enquiry = CallbackEnquiry::findOrFail($id);

        return view(
            'admin.callback-enquiries.show',
            compact('enquiry')
        );
    }

    public function export()
    {
        return Excel::download(
            new CallbackEnquiriesExport(),
            'callback-enquiries.xlsx'
        );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $enquiry = CallbackEnquiry::findOrFail($id);

        $enquiry->delete();

        return redirect()
            ->route('admin.callback-enquiries.index')
            ->with('success', 'Callback enquiry deleted successfully.');
    }
}