<?php

namespace App\Imports;

use App\Models\Models;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithStartRow;

class ModelImport implements ToCollection, WithStartRow
{
    /**
     * @return int
     */
    public function startRow(): int
    {
        // Start reading from row 2 (skipping header)
        return 2;
    }

    public function collection(Collection $rows)
    {
        DB::transaction(function () use ($rows) {
            foreach ($rows as $row) {
                // Skip empty rows (checking for name/slug at index 0)
                if (empty($row[0])) {
                    continue;
                }

                // Find the existing model by its unique slug/name
                $model = Models::where('slug', $row[0])->first();
                if ($model) {
                    // Update only 'sequence' if provided
                    if ($row->has(1)) {
                        $model->sequence = (isset($row[1]) && $row[1] !== '') ? $row[1] : null;
                    }
                    // Update only 'series' if provided
                    if ($row->has(4)) {
                        $model->series = $row[4] ?? null;
                    }
                    
                    $model->save();
                }
            }
        });
    }
}
