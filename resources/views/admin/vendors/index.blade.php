@extends('admin.layouts.admin')

@section('css')
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
@endsection

@section('content')
    <div class="card mt-4">
        <div class="card-header card-header-bg text-white">
            <h6 class="d-flex align-items-center mb-0 dt-heading">Staff List</h6>
        </div>
        <div class="card-body">
            <table id="vendors-table" class="table table-bordered mt-4 dt-style">
                <thead><button id="deleteAllBtn" class="btn btn-danger mt-2">Delete All</button>
                    <tr>
                        <th><input type="checkbox" id="selectAll"></th>
                        <th>{{ __('cms.vendors.id') }}</th>
                        <th>{{ __('cms.vendors.name') }}</th>
                        <th>{{ __('cms.vendors.email') }}</th>
                        <th>{{ __('cms.vendors.phone') }}</th>
                        <th>{{ __('cms.vendors.status') }}</th>
                        <th>{{ __('cms.vendors.actions') }}</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>

    <!-- Delete Modal -->
    <div class="modal fade" id="deleteVendorModal" tabindex="-1" aria-labelledby="deleteVendorModalLabel" aria-hidden="true">
        <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
            <h5 class="modal-title" id="deleteVendorModalLabel">{{ __('cms.vendors.modal_confirm_delete_title') }}</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">{{ __('cms.vendors.modal_confirm_delete_body') }}</div>
            <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('cms.vendors.cancel') }}</button>
            <button type="button" class="btn btn-danger" id="confirmDeleteVendor">{{ __('cms.vendors.delete') }}</button>
            </div>
        </div>
        </div>
    </div>
@endsection

@section('js')
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

@php
    $datatableLang = __('cms.datatables');
@endphp

@if (session('success'))
<script>
    toastr.success("{{ session('success') }}", "{{ __('cms.vendors.success') }}", {
        closeButton: true,
        progressBar: true,
        positionClass: "toast-top-right",
        timeOut: 5000
    });
</script>
@endif

<script>
$(document).ready(function() {
    $('#selectAll').on('click', function(){
        $('input[name="ids[]"]').prop('checked', this.checked);
    });
    $('#deleteAllBtn').click(function(){
        let ids = [];
        $('input[name="ids[]"]:checked').each(function() {
        ids.push($(this).val());
        });

        if(ids.length === 0){
        alert('Please select at least one record');
        return;
        }

        if(confirm('Are you sure you want to delete selected records?')){
        $.ajax({
        url: "{{ route('admin.vendors.destroyall') }}",
        type: "DELETE",
        data: {
        ids: ids,
        _token: "{{ csrf_token() }}"
        },

        success: function(res){
        alert(res.message);
       window.location.href = window.location.href;
        }
        });
        }
    });
    $('#vendors-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('admin.vendors.data') }}",
            type: "GET"
        },
        columns: [
            { data: 'checkbox', orderable: false, searchable: false },
            { data: 'id', name: 'id' },
            { data: 'name', name: 'name' },
            { data: 'email', name: 'email' },
            { data: 'phone', name: 'phone' },
            {
                data: 'status',
                name: 'status',
                render: function(data) {
                    return data === 'active'
                        ? '<span class="badge bg-success">{{ __('cms.vendors.active') }}</span>'
                        : '<span class="badge bg-danger">{{ __('cms.vendors.inactive') }}</span>';
                }
            },
            {
                data: 'action',
                orderable: false,
                searchable: false,
                render: function(data, type, row) {
                    var editUrl = '{{ route("admin.vendors.edit", ":id") }}'.replace(':id', row.id);
                    var editBtn = '<span class="border border-edit dt-trash rounded-3 d-inline-block"><a href="' + editUrl + '" class=""><i class="bi bi-pencil-fill pencil-edit-color"></i></a></span>';

                    var deleteBtn = '<span class="border border-danger dt-trash rounded-3 d-inline-block" onclick="deleteVendor(' + row.id + ')"> <i class="bi bi-trash-fill text-danger"></i> </span>';

                    return editBtn + ' ' + deleteBtn;
                }

                // render: function(data, type, row) {


                //     return `<span class="border border-danger dt-trash rounded-3 d-inline-block"
                //                 onclick="deleteVendor(${row.id})">
                //                 <i class="bi bi-trash-fill text-danger"></i>
                //             </span>`;
                // }
            }
        ],
        pageLength: 10,
        language: @json($datatableLang)
    });
});

let vendorToDeleteId = null;

function deleteVendor(id) {
    vendorToDeleteId = id;
    $('#deleteVendorModal').modal('show');

    $('#confirmDeleteVendor').off('click').on('click', function() {
        if (vendorToDeleteId !== null) {
            $.ajax({
                url: '{{ route('admin.vendors.destroy', ':id') }}'.replace(':id', vendorToDeleteId),
                method: 'DELETE',
                data: {
                    _token: "{{ csrf_token() }}",
                },
                success: function(response) {
                    if (response.success) {
                        $('#vendors-table').DataTable().ajax.reload();
                        toastr.error(response.message, "Deleted", {
                            closeButton: true,
                            progressBar: true,
                            positionClass: "toast-top-right",
                            timeOut: 5000
                        });
                        $('#deleteVendorModal').modal('hide');
                    }
                },
                error: function() {
                    toastr.error("{{ __('cms.vendors.error_delete') }}", "Error");
                    $('#deleteVendorModal').modal('hide');
                }
            });
        }
    });
}
</script>
@endsection
