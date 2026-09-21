
<?php
require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();


ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Get the full system path for Excel or PHP fopen
$fullPath = storage_path('app/public/import/import.xlsx');

// Check if it's an Excel file
if ( pathinfo($fullPath, PATHINFO_EXTENSION) == 'xlsx') { 
    // $request->validate([
    //     'file' => 'required|mimes:xlsx,csv,xls'
    // ]);
    try { 
        // Your old set_time_limit can stay as a backup
        set_time_limit(600); 

        // The new Chunked Import call
        \Maatwebsite\Excel\Facades\Excel::import(new \App\Imports\ProductImport, $fullPath);

        echo "Import Completed Successfully";
        //return redirect()->route('admin.products.index')
        //  ->with('success', __('Data imported successfully!'));
    } catch (\Exception $e) {

        // Helpful for debugging
        echo "Import Failed";
    }

    echo "Processing: ";
}

?>
