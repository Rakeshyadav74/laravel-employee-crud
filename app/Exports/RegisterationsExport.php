<?php

namespace App\Exports;

use App\Models\Registeration;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class RegisterationsExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Registeration::select(
            'id',
            'name',
            'email',
            'phone',
            'sex',
            'address',
            'created_at'
        )->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Name',
            'Email',
            'Phone',
            'Sex',
            'Address',
            'Created At'
        ];
    }
}