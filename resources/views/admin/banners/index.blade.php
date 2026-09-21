@extends('admin.layouts.admin')

@section('title', 'All Banners')

@section('css')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
@section('content')
    <div class="container">
        <button type="button" class="btn btn-info"><a class="nav-link {{ Route::currentRouteName() == 'admin.banners.create' ? 'active' : '' }}"
            href="{{ route('admin.banners.create') }}">Add Slider</a></button>
    </div>
       <div class="card mt-4">
    <div class="card-header card-header-bg text-white">
        <h6 class="d-flex align-items-center mb-0 dt-heading">Slider</h6>
    </div>
    <div class="card-body">
                <table id="banners-table" class="table table-bordered">
                    <thead><button id="deleteAllBtn" class="btn btn-danger mt-2">Delete All</button>
                        <tr>
                            <th><input type="checkbox" id="selectAll"></th>
                            <th>{{ __('cms.banners.id') }}</th>
                            <th>Slider Name</th>
                            <th>Slider Url</th>
                            <th>{{ __('cms.banners.image') }}</th>
                            <th>Sequence</th>
                            <th>{{ __('cms.banners.status') }}</th>
                            <th>{{ __('cms.banners.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="deleteBannerModal" tabindex="-1" aria-labelledby="deleteBannerModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteBannerModalLabel">{{ __('cms.banners.massage_confirm') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body"> {{ __('cms.banners.confirm_delete') }}</div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('cms.banners.massage_cancel') }}</button>
                    <button type="button" class="btn btn-danger" id="confirmDeleteBanner">{{ __('cms.banners.massage_delete') }}</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
@php
    $datatableLang = __('cms.datatables');
@endphp

@if (session('success'))
<script>
    toastr.success("{{ session('success') }}", "{{ __('cms.banners.success') }}", {
        closeButton: true,
        progressBar: true,
        positionClass: "toast-top-right",
        timeOut: 5000
    });
</script>
@endif
    <script>

    $(document).ready(function() {
        $('#banners-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('admin.banners.data') }}",
                type: 'POST',
                data: function(d) {
                    d._token = "{{ csrf_token() }}";
                }
            },
            columns: [
                { data: 'checkbox', orderable: false, searchable: false },
                { data: 'id', name: 'id' },
                { data: 'name', name: 'name' },
                { data: 'url', name: 'url' },
                { data: 'image', name: 'images', orderable: false, searchable: false },
                { data: 'sequence', name: 'sequence' },
                {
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
                    name: 'action',
                    orderable: false,
                    searchable: false,
                    render: function(data, type, row) {
                        var editBtn = '<span class="border border-edit dt-trash rounded-3 d-inline-block"><a href="{{ url('admin/banners') }}/' + row.id + '/edit"><i class="bi bi-pencil-fill pencil-edit-color"></i></a></span>';
                        var deleteBtn = '<span class="border border-danger dt-trash rounded-3 d-inline-block" onclick="deleteBanner(' + row.id + ')"><i class="bi bi-trash-fill text-danger"></i></span>';
                        return editBtn + ' ' + deleteBtn;
                    }
                }
            ],

            pageLength: 10,
            language: @json($datatableLang)
        });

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
                    url: "{{ route('admin.banners.destroyall') }}",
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

        $(document).on('change', '.toggle-status', function() {
            var bannerId = $(this).data('id');
            var isActive = $(this).prop('checked') ? 1 : 0;
            $.ajax({
                url: '{{ route('admin.banners.updateStatus') }}',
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

    let bannerToDeleteId = null;

    function deleteBanner(id) {
        bannerToDeleteId = id;
        $('#deleteBannerModal').modal('show');

        $('#confirmDeleteBanner').off('click').on('click', function() {
            if (bannerToDeleteId !== null) {
                $.ajax({
                    url: '{{ route('admin.banners.destroy', ':id') }}'.replace(':id', bannerToDeleteId),
                    method: 'DELETE',
                    data: {
                        _token: "{{ csrf_token() }}",
                    },
                    success: function(response) {
                        if (response.success) {
                            $('#banners-table').DataTable().ajax.reload();
                            toastr.error(response.message, "Deleted", {
                                closeButton: true,
                                progressBar: true,
                                positionClass: "toast-top-right",
                                timeOut: 5000
                            });
                            $('#deleteBannerModal').modal('hide');
                        } else {
                            toastr.error(response.message, "Error", {
                                closeButton: true,
                                progressBar: true,
                                positionClass: "toast-top-right",
                                timeOut: 5000
                            });
                        }
                    },
                    error: function(xhr) {
                        toastr.error('Error deleting banner!', "Error", {
                            closeButton: true,
                            progressBar: true,
                            positionClass: "toast-top-right",
                            timeOut: 5000
                        });
                        $('#deleteBannerModal').modal('hide');
                    }
                });
            }
        });
    }

    </script>
@endsection


