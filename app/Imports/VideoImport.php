<?php

namespace App\Imports;

use App\Models\Video;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithStartRow;

class VideoImport implements ToCollection, WithStartRow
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
                // Skip empty rows (checking for url at index 0)
                if (empty($row[0])) {
                    continue;
                }

                // Map columns: 
                // 0 => url, 1 => type, 2 => status
                $video = new Video();
                $video->url = $row[0];
                
                if (!empty($row[1])) {
                    $video->type = $row[1];
                } else {
                    $video->type = 'youtube'; // default
                }
                
                // Status defaults to 1 if not provided or empty
                $video->status = isset($row[2]) && $row[2] !== '' ? (int)$row[2] : 1;
                
                $video->save();
            }
        });
    }
}
