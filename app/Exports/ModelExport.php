<?php

namespace App\Exports;

use App\Models\Models;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ModelExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Models::select('slug', 'sequence', 'category', 'brand', 'series', 'logo_url', 'status')->get();
    }

    public function headings(): array
    {
        return [
            'Slug',
            'Sequence',
            'Category ID',
            'Brand ID',
            'Series',
            'Logo URL',
            'Status'
        ];
    }
}
