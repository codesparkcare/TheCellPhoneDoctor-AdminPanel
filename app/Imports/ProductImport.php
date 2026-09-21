<?php

namespace App\Imports;

use App\Models\Models;
use App\Models\Product;
use App\Models\SiteSetting;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithStartRow;

// 1. Added WithStartRow to handle the header correctly
class ProductImport implements ToCollection, WithChunkReading, WithStartRow
{
    public function collection(Collection $rows)
    {
        try {
            // Fetch once per chunk, exit early if disabled
            $cronValue = SiteSetting::where('id', 1)->value('cron');
            if ($cronValue != 1) {
                return;
            }

            DB::transaction(function () use ($rows) {
                $resolvedProducts = [];
                
                foreach ($rows as $row) {

                    // Skip empty rows to prevent array offset errors
                    if (!isset($row[3])) {
                        continue;
                    }

                    // 2. Manage the Model using firstOrNew (Eliminates redundant SELECT queries)
                    $model = Models::firstOrNew(['slug' => $row[3]]);

                    // Only overwrite fields if the Excel row actually contains data for them
                    if (!empty($row[5])) $model->sequence = $row[5];
                    if (!empty($row[4])) $model->logo_url = $row[4];

                    $model->category = $row[0];
                    $model->brand = $row[1];
                    $model->status = true;
                    
                    if ($model->isDirty()) {
                        $model->save();
                    }

                    // 3. Manage the Product
                    $productKey = "1-{$row[2]}-{$row[0]}-{$row[1]}-{$model->id}";
                    if (isset($resolvedProducts[$productKey])) {
                        $product = $resolvedProducts[$productKey];
                    } else {
                        $product = Product::firstOrCreate(
                            [
                                'shop_id' => 1,
                                'spare_id' => $row[2],
                                'category_id' => $row[0],
                                'brand_id' => $row[1],
                                'model_id' => $model->id
                            ],
                            [
                                'product_type' => 'variable',
                                'sequence' => 1
                            ]
                        );
                        $resolvedProducts[$productKey] = $product;
                    }

                    // 4. Manage Variants
                    $sparecount = round((count($row) - 6) / 7);

                    for ($i = 0; $i < $sparecount; $i++) {
                        $slug = $row[6 + ($i * 7)] ?? null;

                        if (!$slug) {
                            continue;
                        }

                        // Again, use firstOrNew to prevent redundant SELECT queries in loops
                        $variant = $product->variants()->firstOrNew(['variant_slug' => $slug]);

                        if (!empty($row[8 + ($i * 7)])) $variant->sequence = $row[8 + ($i * 7)];
                        if (!empty($row[7 + ($i * 7)])) $variant->image = $row[7 + ($i * 7)];
                        if (isset($row[12 + ($i * 7)])) $variant->price = $row[12 + ($i * 7)];
                        if (isset($row[10 + ($i * 7)])) $variant->regular_price = $row[10 + ($i * 7)];
                        if (isset($row[11 + ($i * 7)])) $variant->discount_price = $row[11 + ($i * 7)];
                        if (!empty($row[9 + ($i * 7)])) $variant->description = $row[9 + ($i * 7)];
                        if (!empty($row[13 + ($i * 7)])) $variant->warranty = $row[13 + ($i * 7)];

                        // Note: Kept your original spelling 'warranty_discription'
                        if (!empty($row[14 + ($i * 7)])) $variant->warranty_discription = $row[14 + ($i * 7)];

                        $variant->is_primary = 1;
                        
                        if ($variant->isDirty()) {
                            $variant->save();
                        }

                        // 5. Translations
                        $variant->translations()->updateOrCreate(
                            ['language_code' => 'en'],
                            ['name' => $row[6]]
                        );
                    }
                }
            });
        } catch (\Throwable $th) {
            // 6. Log the error so you can actually debug import failures
            Log::error('Product Import Failed', [
                'error' => $th->getMessage(),
                'line' => $th->getLine(),
                'file' => $th->getFile()
            ]);
        }
    }

    public function chunkSize(): int
    {
        return 1000;
    }

    // 7. Implement startRow to safely skip the header file-wide
    public function startRow(): int
    {
        return 2;
    }
}
