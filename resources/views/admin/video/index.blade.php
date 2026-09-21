

@extends('admin.layouts.admin')

@section('css')
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
@endsection

@section('content')
<div class="container d-flex gap-2">
    <button type="button" class="btn btn-info"><a
            class="nav-link text-white {{ Route::currentRouteName() == 'admin.video.create' ? 'active' : '' }}"
            href="{{ route('admin.video.create') }}">Add Video</a></button>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#importVideoModal">
        Import Videos
    </button>
</div>
    <div class="card mt-4">
        <div class="card-header card-header-bg text-white">
            <h6 class="d-flex align-items-center mb-0 dt-heading">Manage Video
            </h6>
        </div>

        <div class="card-body">
            <table id="brands-table" class="table table-bordered mt-4 dt-style">
                <thead>
                    <button id="deleteAllBtn" class="btn btn-danger mt-2">Delete All</button>
                    <tr>
                        <th><input type="checkbox" id="selectAll"></th>
                        <th>{{ __('cms.brands.id') }}</th>
                        <th>Url</th>
                        <th>Type</th>
                        <th>{{ __('cms.brands.status') }}</th>
                        <th>{{ __('cms.brands.action') }}</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>

    <!-- Delete Modal -->
    <div class="modal fade" id="deleteBrandModal" tabindex="-1" aria-labelledby="deleteBrandModalLabel" aria-hidden="true">
        <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
            <h5 class="modal-title" id="deleteBrandModalLabel">{{ __('cms.brands.massage_confirm') }}</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body"> Are you sure you want to delete this Faq? </div>
            <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('cms.brands.massage_cancel') }}</button>
            <button type="button" class="btn btn-danger" id="confirmDeleteBrand">{{ __('cms.brands.massage_delete') }}</button>
            </div>
        </div>
        </div>
    </div>
    <!-- End Delete Modal -->

    <!-- Import Modal -->
    <div class="modal fade" id="importVideoModal" tabindex="-1" aria-labelledby="importVideoModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('admin.video.import') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="importVideoModalLabel">Import Videos</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="importFile" class="form-label">Upload Excel/CSV File</label>
                            <input class="form-control" type="file" id="importFile" name="file" accept=".xlsx, .xls, .csv" required>
                        </div>
                        <p class="text-muted small">
                            Format: URL, Type (youtube, vimeo), Status (1/0)
                        </p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Import</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- End Import Modal -->
@endsection

@section('js')
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    @php
        $datatableLang = __('cms.datatables');
    @endphp

    @if (session('success'))
        <script>
            toastr.success("{{ session('success') }}", "{{ __('cms.brands.success') }}", {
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
                    url: "{{ route('admin.video.destroyall') }}",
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

        $('#brands-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('admin.video.getData') }}",
                type: 'GET',
                data: function(d) {
                    d._token = "{{ csrf_token() }}";
                }
            },
            columns: [
                { data: 'checkbox', orderable: false, searchable: false },
                { data: 'id', name: 'id' },
                { data: 'url', name: 'url' },

                { data: 'type', name: 'type' },
                {
                    data: 'status',
                    name: 'status',
                    render: function(data, type, row) {
                        if(data != 0){
                        // Render a toggle switch based on the status value
                        var isChecked = data ? 'checked' : ''; // If active, checked
                        }else{
                        var isChecked = '';
                        }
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
                        var editUrl = '{{ route("admin.video.edit", ":id") }}'.replace(':id', row.id);
                        var editBtn = '<span class="border border-edit dt-trash rounded-3 d-inline-block" ><a href="' + editUrl + '" class=""><i class="bi bi-pencil-fill pencil-edit-color"></i></a></span>';
                        var deleteBtn = '<span class="border border-danger dt-trash rounded-3 d-inline-block" onclick="deleteBrand(' + row.id + ')"> <i class="bi bi-trash-fill text-danger"></i> </span>';
                        return editBtn + ' ' + deleteBtn;
                    }
                }
            ],
            pageLength: 10,
            language: @json($datatableLang)
        });

        // Handle toggle switch (activate/deactivate status)
        $(document).on('change', '.toggle-status', function() {
            var brandId = $(this).data('id');
            var isActive = $(this).prop('checked') ? 1 : 0; // 1 for active, 0 for inactive
            $.ajax({
                url: '{{ route('admin.video.updateStatus') }}',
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

    });


    let brandToDeleteId = null;

    function deleteBrand(id) {
        brandToDeleteId = id;
        $('#deleteBrandModal').modal('show');

        $('#confirmDeleteBrand').off('click').on('click', function() {
            if (brandToDeleteId !== null) {
                $.ajax({
                    url: '{{ route('admin.video.destroy', ':id') }}'.replace(':id', brandToDeleteId),
                    method: 'DELETE',
                    data: {
                        _token: "{{ csrf_token() }}",
                    },
                    success: function(response) {
                        if (response.success) {
                            $('#brands-table').DataTable().ajax.reload();
                            console.log(response.message);

                            toastr.error(response.message, "Deleted", {
                                closeButton: true,
                                progressBar: true,
                                positionClass: "toast-top-right",
                                timeOut: 5000
                            });

                            $('#deleteBrandModal').modal('hide');
                        } else {
                            console.log(response.message);
                        }
                    },
                    error: function(xhr) {
                        console.log('Error deleting Video!');
                        $('#deleteBrandModal').modal('hide');
                    }
                });
            }
        });
    }

</script>
@endsection

