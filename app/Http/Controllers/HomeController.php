<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Store;
use App\Models\Customer;
use App\Exports\GalleryExport;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    { //total sales , total order , store , customer
        $data = array();
        $getOrder = Order::all();
        $amount = 0;
        for ($i = 0; $i < count($getOrder); $i++) {
            $amount += $getOrder[$i]->total_amount;
        }
        $data['amount'] = $amount;
        $data['totalOrder'] = count($getOrder);
        $data['totalStore'] = count(Store::all());
        $data['totalCustomer'] = count(Customer::all());

        return view('admin.home', compact('data'));
    }
    public function gallery()
    {
        return view('admin.gallery');
    }
    public function import()
    {
        return view('admin.import');
    }
    public function galleryExport()
    {

        // Specify the folder inside storage/app/
        $folderToScan = 'public/photos/1/' . $_GET['folderName'];

        $fileName = 'gallery_export_' . time() . '.xlsx';
        $savePath = 'public/' . $fileName;

        // 1. Store the file on the server disk
        \Maatwebsite\Excel\Facades\Excel::store(
            new GalleryExport($folderToScan),
            $savePath
        );

        // 2. Clear any buffer and output a direct link
        if (ob_get_level()) ob_end_clean();
        echo '
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="modal fade" id="exportModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title">Export Successful</h5>
      </div>
      <div class="modal-body text-center">
        <p>The file <strong>' . $fileName . '</strong> has been generated.</p>
        <a href="' . asset('storage/' . $fileName) . '" class="btn btn-success">Download Excel File</a>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="window.history.back()">Back</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    var myModal = new bootstrap.Modal(document.getElementById("exportModal"));
    myModal.show();
</script>';
        exit;
    }
}
