@extends('admin.layouts.admin')

@section('css')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <style>
        #orders-table th,
        #orders-table td {
            white-space: nowrap;
            vertical-align: middle;
        }
        #orders-table .order-status-select {
            min-width: 135px;
        }
    </style>
@endsection

@section('content')
<div class="card mt-4">


    <div class="card-header card-header-bg text-white">
        <h6>{{ __('cms.orders.title') }}</h6>
    </div>
    <div class="card-body">
        <div class="row mb-4">
            <div class="col-md-3">
                <label for="filterDate" class="form-label">Filter by Date</label>
                <input type="date" id="filterDate" class="form-control">
            </div>
            <div class="col-md-3">
                <label for="filterStatus" class="form-label">Filter by Status</label>
                <select id="filterStatus" class="form-control">
                    <option value="">All</option>
                    <option value="New Order">New Order</option>
                    <option value="Accept">Accept</option>
                    <option value="Pick Up">Pick Up</option>
                    <option value="In Processing">In Processing</option>
                    <option value="Completed">Completed</option>
                    <option value="Dispatch">Dispatch</option>
                    <option value="Cancel">Cancel</option>
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end gap-2">
                <button id="filterBtn" class="btn btn-primary w-100">Filter</button>
                <button id="clearFilterBtn" class="btn btn-secondary" title="Clear Filters">
                    <i class="bi bi-x-circle"></i>
                </button>
            </div>
        </div>

        <div class="mt-3">
            <table id="orders-table" class="table table-bordered w-100">
                <thead>
                    <tr>
                        <th>{{ __('cms.orders.id') }}</th>
                        <th>Customer Name</th>
                        <th>Customer Phone</th>
                        <th>{{ __('cms.orders.order_date') }}</th>
                        <th>Service Type</th>
                        <th>Store Name</th>
                        <th>Preferred Pickup Date</th>
                        <th>Preferred Time Slot</th>
                        <th>Brand</th>
                        <th>{{ __('cms.orders.status') }}</th>
                        <th>{{ __('cms.orders.total_price') }}</th>

                        <th>{{ __('cms.orders.action') }}</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteOrderModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ __('cms.orders.delete_confirm_title') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">{{ __('cms.orders.delete_confirm_message') }}</div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('cms.orders.delete_cancel') }}</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteOrder">{{ __('cms.orders.delete_button') }}</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

@php
    $datatableLang = __('cms.datatables');
@endphp

{{-- Session-based Toastr (redirect success messages) --}}
@if (session('success'))
    <script>
        toastr.success("{{ session('success') }}", "{{ __('cms.orders.success') }}", {
            closeButton: true,
            progressBar: true,
            positionClass: "toast-top-right",
            timeOut: 5000
        });
    </script>
@endif
@if (session('error'))
    <script>
        toastr.error("{{ session('error') }}", "Error", {
            closeButton: true,
            progressBar: true,
            positionClass: "toast-top-right",
            timeOut: 5000
        });
    </script>
@endif

<script>
    // Handle toggle switch (acti
    // vate/deactivate status)
    $(document).on('change', '#orderStatus', function() {
        var brandId = $(this).data('id');
        var isActive = $(this).val(); // 1 for active, 0 for inactive

        $.ajax({
            url: '{{ route('admin.orders.updateStatus') }}',
            method: 'POST',
            data: {
            _token: "{{ csrf_token() }}",
            id: brandId,
            status: isActive
        },
        success: function(response) {
        // Optionally show a success message
        if (response.success) {
        toastr.success(response.message, "Updated", {
        closeButton: true,
        progressBar: true,
        positionClass: "toast-top-right",
        timeOut: 5000
        });
        } else {
        toastr.error(response.message, "Failed", {
        closeButton: true,
        progressBar: true,
        positionClass: "toast-top-right",
        timeOut: 5000
        });
        }
        },
        error: function() {
        // Optionally show an error message
        alert('Error updating status!');
        // Revert the toggle if something goes wrong
        $(this).prop('checked', !isActive);
        }
        });
    });


$(document).ready(function () {
    const table = $('#orders-table').DataTable({
        processing: true,
        serverSide: true,
        scrollX: true,
        ajax: {
            url: "{{ route('admin.orders.data') }}",
            type: 'POST',
            data: function (d) {
                d._token = "{{ csrf_token() }}";
                d.date = $('#filterDate').val();
                d.status = $('#filterStatus').val();
            }
        },
        columns: [
            { data: 'id', name: 'id' },
            { data: 'name', name: 'name' },
            { data: 'phone', name: 'phone' },
            { data: 'order_date', name: 'order_date', orderable: false, searchable: false },
            { data: 'service_type', name: 'service_type' },
            { data: 'store_name', name: 'store_name' },
            { data: 'pickup_date', name: 'pickup_date', orderable: false },
            { data: 'pickup_time', name: 'pickup_time' },
            { data: 'brand', name: 'brand' },
            {
            data: 'status',
            name: 'status',
            orderable: false,
            searchable: false,
                render: function(data, type, row) {
                var isChecked = data;
                return `<select id="orderStatus" name="orderStatus" class="form-control order-status-select" data-id="${row.id}">
                    <option value="${isChecked}">${isChecked}</option>
                    <option value="New Order"> New Order</option>
                    <option value="Accept">Accept</option>
                    <option value="Pick Up">Pick Up</option>
                    <option value="In Processing"> In Processing</option>
                    <option value="Completed">Completed</option>
                    <option value="Dispatch"> Dispatch</option>
                    <option value="Cancel">Cancel</option>

                </select>`;
                }
            },
            { data: 'total_price', name: 'total_price', orderable: false, searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ],
        pageLength: 10,
        language: @json($datatableLang),
        order: [[0, 'desc']]
    });

    $('#filterBtn').on('click', function() {
        table.ajax.reload();
    });

    $('#clearFilterBtn').on('click', function() {
        $('#filterDate').val('');
        $('#filterStatus').val('');
        table.ajax.reload();
    });

    let orderToDeleteId = null;

    window.deleteOrder = function(id) {
        orderToDeleteId = id;
        $('#deleteOrderModal').modal('show');
    }

    $('#confirmDeleteOrder').on('click', function() {
        if(orderToDeleteId === null) return;

        $.ajax({
            url: '{{ route("admin.orders.destroy", ":id") }}'.replace(':id', orderToDeleteId),
            type: 'DELETE',
            data: { _token: "{{ csrf_token() }}" },
            success: function(res) {
                if(res.success) {
                    table.ajax.reload(null, false);
                    toastr.error(res.message || 'Order deleted successfully', "Deleted", {
                        closeButton: true,
                        progressBar: true,
                        positionClass: "toast-top-right",
                        timeOut: 5000
                    });
                    $('#deleteOrderModal').modal('hide');
                    orderToDeleteId = null;
                } else {
                    toastr.error(res.message || 'Failed to delete order', "Error", {
                        closeButton: true,
                        progressBar: true,
                        positionClass: "toast-top-right",
                        timeOut: 5000
                    });
                }
            },
            error: function() {
                toastr.error('An error occurred while deleting the order', "Error", {
                    closeButton: true,
                    progressBar: true,
                    positionClass: "toast-top-right",
                    timeOut: 5000
                });
                $('#deleteOrderModal').modal('hide');
            }
        });
    });
});
</script>
@endsection
