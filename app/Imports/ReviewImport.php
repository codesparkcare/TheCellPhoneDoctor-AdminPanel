<?php

namespace App\Imports;

use App\Models\Review;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithStartRow;

class ReviewImport implements ToCollection, WithStartRow
{
    /**
     * @return int
     */
    public function startRow(): int
    {
        // Start reading from row 2 (skipping header)
        return 2;
    }

    /**
     * @param Collection $rows
     */
    public function collection(Collection $rows)
    {
        DB::transaction(function () use ($rows) {
            foreach ($rows as $row) {
                // Skip empty rows (checking for name at index 0)
                if (!isset($row[0])) {
                    continue;
                }

                // Map columns: 
                // 0 => name, 1 => rating, 2 => image, 3 => description, 4 => status
                $review = new Review();
                $review->name = $row[0];
                $review->rating = isset($row[1]) ? (int)$row[1] : 5;
                if (!empty($row[2])) {
                    $review->image = $row[2];
                }
                if (!empty($row[3])) {
                    $review->description = $row[3];
                }
                
                // Status defaults to 1 if not provided or empty
                $review->status = isset($row[4]) && $row[4] !== '' ? (int)$row[4] : 1;
                
                $review->save();
            }
        });
    }
}
