<?php

namespace App\Exports;

use App\Models\ContactEnquiry;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ContactEnquiriesExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return ContactEnquiry::latest()
            ->get([
                'id',
                'name',
                'email',
                'phone',
                'country',
                'state',
                'city',
                'message',
                'created_at'
            ]);
    }

    public function headings(): array
    {
        return [
            'ID',
            'Name',
            'Email',
            'Phone',
            'Country',
            'State',
            'City',
            'Message',
            'Submitted On'
        ];
    }
}