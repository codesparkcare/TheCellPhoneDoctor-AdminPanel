<?php

namespace App\Imports;

use App\Models\CustomerStory;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithStartRow;

class CustomerStoryImport implements ToCollection, WithStartRow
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
                // 0 => name, 1 => c_id (Customer ID), 2 => url (Media URL), 3 => status
                $story = new CustomerStory();
                $story->name = $row[0];
                
                if (isset($row[1])) {
                    $story->c_id = $row[1];
                }
                
                if (isset($row[2])) {
                    $story->url = $row[2];
                }
                
                // Status defaults to 1 if not provided or empty
                $story->status = isset($row[3]) && $row[3] !== '' ? (int)$row[3] : 1;
                
                $story->save();
            }
        });
    }
}
