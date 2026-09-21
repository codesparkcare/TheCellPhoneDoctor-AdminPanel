@extends('admin.layouts.admin')

@section('css')
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    <!-- Toastr CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
@endsection

@section('content')
<button type="button" class="btn btn-info"><a
        class="nav-link {{ Route::currentRouteName() == 'admin.customers.create' ? 'active' : '' }}"
        href="{{ route('admin.blog.create') }}">Add Stories</a></button>
<div class="card mt-4">

    <div class="card-header card-header-bg text-white">
        <h6 class="d-flex align-items-center mb-0 dt-heading">Customer Stories</h6>
    </div>
    <div class="card-body">
        <table id="customers-table" class="table table-bordered mt-4 dt-style">
            <thead>
                <tr>
                    <th>{{ __('cms.customers.id') }}</th>
                    <th>{{ __('cms.customers.name') }}</th>
                    <th>Video Link</th>
                    <th>{{ __('cms.customers.status') }}</th>
                    <th>{{ __('cms.customers.actions') }}</th>
                </tr>
            </thead>
        </table>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteCustomerModal" tabindex="-1" aria-labelledby="deleteCustomerModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteCustomerModalLabel">{{ __('cms.customers.confirm_delete_title') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            {{ __('cms.customers.confirm_delete_message') }}
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('cms.customers.cancel_button') }}</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteCustomer">{{ __('cms.customers.delete_button') }}</button>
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
    toastr.success("{{ session('success') }}", "{{ __('cms.customers.success_title') }}", {
        closeButton: true,
        progressBar: true,
        positionClass: "toast-top-right",
        timeOut: 5000
    });
</script>
@endif

<script>
$(document).ready(function() {
    $('#customers-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('admin.customers.getstory') }}",
            type: "GET"
        },
        columns: [
            { data: 'id', name: 'id' },
            { data: 'name', name: 'name' },
            { data: 'url', name: 'image' , render: function(data) {
            return data != ''
            ? '<a href="{{env('APP_URL') }}/'+data+'" target="_blank">Click here</a>'
            : 'No Video';
            }},   {
            data: 'status',
            name: 'status',
            orderable: false,
            searchable: false,
            render: function(data, type, row) {
            var isChecked = data ? 'checked' : '';
            return `<label class="switch">
                <input type="checkbox" class="toggle-status" data-id="${row.id}" ${isChecked}>
                <span class="slider round"></span>
            </label>`;
            }
            },
            {
                data: 'action',
                orderable: false,
                searchable: false,
                render: function(data, type, row) {
                    return `<span class="border border-danger dt-trash rounded-3 d-inline-block"
                                onclick="deleteCustomer(${row.id})">
                                <i class="bi bi-trash-fill text-danger"></i>
                            </span>`;
                }
            }
        ],
        pageLength: 10,
        language: @json($datatableLang)
    });
    $(document).on('change', '.toggle-status', function() {
        var bannerId = $(this).data('id');
        var isActive = $(this).prop('checked') ? 1 : 0;
        $.ajax({
            url: '{{ route('admin.customers.updateStorieStatus') }}',
            method: 'POST',
            data: {
            _token: "{{ csrf_token() }}",
            id: bannerId,
            status: isActive
        },
        success: function(response) {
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
            alert('Error updating status!');
            $(this).prop('checked', !isActive);
        }
        });
    });
});

let customerToDeleteId = null;

function deleteCustomer(id) {
    customerToDeleteId = id;
    $('#deleteCustomerModal').modal('show');

    $('#confirmDeleteCustomer').off('click').on('click', function() {
        if (customerToDeleteId !== null) {
            $.ajax({
                url: '{{ route('admin.customers.destroystory', ':id') }}'.replace(':id', customerToDeleteId),
                method: 'DELETE',
                data: {
                    _token: "{{ csrf_token() }}",
                },
                success: function(response) {
                    if (response.success) {
                        $('#customers-table').DataTable().ajax.reload();
                        toastr.error(response.message, "Deleted", {
                            closeButton: true,
                            progressBar: true,
                            positionClass: "toast-top-right",
                            timeOut: 5000
                        });
                        $('#deleteCustomerModal').modal('hide');
                    }
                },
                error: function() {
                    toastr.error("Error deleting customer!", "Error");
                    $('#deleteCustomerModal').modal('hide');
                }
            });
        }
    });
}
</script>
@endsection
