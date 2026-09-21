
<?php


// 1. Load the Composer Autoloader
require __DIR__ . '/vendor/autoload.php';


// 2. Start the Laravel Application
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();


ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

use App\Exports\GalleryExport;
use Maatwebsite\Excel\Facades\Excel;

if (ob_get_contents()) ob_end_clean();

// Specify the folder inside storage/app/
$folderToScan = 'public/photos/1/Brand';


\Maatwebsite\Excel\Facades\Excel::download(
    new GalleryExport($folderToScan),
    'galleryexport.xlsx'
)->send();

die("success");

