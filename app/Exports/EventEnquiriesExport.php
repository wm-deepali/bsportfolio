<?php

namespace App\Exports;

use App\Models\EventEnquiry;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class EventEnquiriesExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return EventEnquiry::with('event')
            ->latest()
            ->get()
            ->map(function ($enquiry) {

                return [
                    'id'         => $enquiry->id,
                    'event'      => $enquiry->event->title ?? '-',
                    'name'       => $enquiry->name,
                    'email'      => $enquiry->email,
                    'phone'      => $enquiry->phone,
                    'country'    => $enquiry->country,
                    'state'      => $enquiry->state,
                    'city'       => $enquiry->city,
                    'message'    => $enquiry->message,
                    'created_at' => $enquiry->created_at->format('d M Y h:i A'),
                ];
            });
    }

    public function headings(): array
    {
        return [
            'ID',
            'Event',
            'Name',
            'Email',
            'Phone',
            'Country',
            'State',
            'City',
            'Message',
            'Submitted On',
        ];
    }
}