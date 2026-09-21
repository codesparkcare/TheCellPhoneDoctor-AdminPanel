<?php

namespace App\Exports;

namespace App\Exports;

use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class GalleryExport implements FromArray, WithHeadings
{
    protected $folderPath;

    public function __construct($folderPath)
    {
        $this->folderPath = $folderPath;
    }

    public function array(): array
    {
        // Get all files from the specific folder in storage/app/
        $files = Storage::files($this->folderPath);

        $fileData = [];
        foreach ($files as $file) {
            $cleanPath = str_replace('public/', '', $file);
            $fileData[] = [
                'name' => basename($file), // Only the filename
                'path' => env('site_url') . 'storage/' . $cleanPath,           // Full path relative to storage
                // 'size' => Storage::size($file) . ' bytes',
                // 'last_modified' => date("Y-m-d H:i:s", Storage::lastModified($file)),
            ];
        }

        return $fileData;
    }

    public function headings(): array
    {
        return [
            'File Name',
            'Storage Path',
            'File Size',
            'Last Modified',
        ];
    }
}

// use Maatwebsite\Excel\Concerns\FromCollection;
// use Maatwebsite\Excel\Concerns\WithDrawings;
// use Maatwebsite\Excel\Concerns\WithHeadings;
// use Maatwebsite\Excel\Concerns\WithCustomStartCell;
// use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
// //use App\Models\Gallery; // Replace with your actual model

// class GalleryExport implements FromCollection, WithDrawings, WithHeadings
// {
//     public function collection()
//     {
//         // Select only the text data (we will add images via the drawings method)
//         return Gallery::select('id', 'name', 'created_at')->get();
//     }

//     public function headings(): array
//     {
//         return ['ID', 'Image Name', 'Created At', 'Preview Image'];
//     }

//     public function drawings()
//     {
//         $drawings = [];
//         $items = Gallery::all();

//         foreach ($items as $index => $item) {
//             // LFM usually returns a path like /storage/photos/1/img.jpg
//             // We need the absolute path on the server
//             $imagePath = public_path($item->image_url);

//             if (file_exists($imagePath)) {
//                 $drawing = new Drawing();
//                 $drawing->setName($item->name);
//                 $drawing->setDescription($item->name);
//                 $drawing->setPath($imagePath);
//                 $drawing->setHeight(50); // Set height in pixels

//                 // Set coordinates: Column D, starting from Row 2
//                 $drawing->setCoordinates('D' . ($index + 2));
//                 $drawings[] = $drawing;
//             }
//         }

//         return $drawings;
//     }
// }
// use Maatwebsite\Excel\Concerns\WithEvents;
// use Maatwebsite\Excel\Events\AfterSheet;

// // ... inside your class ...
// public function registerEvents(): array
// {
//     return [
//         AfterSheet::class => function(AfterSheet $event) {
//             // Set height for all rows (assuming 50 rows, adjust as needed)
//             foreach ($event->sheet->getDelegate()->getRowDimensions() as $rowDimension) {
//                 $rowDimension->setRowHeight(60);
//             }

//             // Or set specifically for the header
//             $event->sheet->getDelegate()->getRowDimension(1)->setRowHeight(20);
//         },
//     ];
// }
