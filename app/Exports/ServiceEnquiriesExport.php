<?php

namespace App\Exports;

use App\Models\ServiceEnquiry;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ServiceEnquiriesExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return ServiceEnquiry::with('service')
            ->latest()
            ->get()
            ->map(function ($enquiry) {

                return [
                    'id'         => $enquiry->id,
                    'service'    => $enquiry->service->title ?? '-',
                    'name'       => $enquiry->name,
                    'email'      => $enquiry->email,
                    'phone'      => $enquiry->phone,
                    'message'    => $enquiry->message,
                    'created_at' => $enquiry->created_at->format('d M Y h:i A'),
                ];
            });
    }

    public function headings(): array
    {
        return [
            'ID',
            'Service',
            'Name',
            'Email',
            'Phone',
            'Message',
            'Submitted On',
        ];
    }
}