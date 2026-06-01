<?php

namespace App\Exports;

use App\Models\CallbackEnquiry;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class CallbackEnquiriesExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return CallbackEnquiry::select(
            'id',
            'name',
            'email',
            'phone',
            'country',
            'state',
            'city',
            'message',
            'form_type',
            'created_at'
        )->latest()->get();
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
            'Form Type',
            'Created At'
        ];
    }
}