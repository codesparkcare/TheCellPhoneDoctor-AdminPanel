

@extends('admin.layouts.admin')

@section('css')
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
@endsection

@section('content')
<div class="container">
    <button type="button" class="btn btn-info"><a
            class="nav-link {{ Route::currentRouteName() == 'admin.models.create' ? 'active' : '' }}"
            href="{{ route('admin.models.create') }}">Add Models</a></button>
            <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#filterModals">
                Filter
            </button>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#importModal">
                Import Models
            </button>
            <a href="{{ route('admin.models.export') }}" class="btn btn-success">
                Export Models (XLSX)
            </a>
</div>

<!-- Import Modal -->
<div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.models.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="importModalLabel">Import Models</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="file">Choose Excel/CSV file:</label>
                        <input type="file" name="file" class="form-control" required accept=".xlsx,.csv,.xls">
                        <small class="form-text text-muted">Format: slug, sequence, category_id, brand_id, series, logo_url, status.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Import</button>
                </div>
            </form>
        </div>
    </div>
</div>
    <div class="card mt-4">
        <div class="card-header card-header-bg text-white">
            <h6 class="d-flex align-items-center mb-0 dt-heading">Manage Models
            </h6>
        </div>

        <div class="card-body">
            <table id="brands-table" class="table table-bordered mt-4 dt-style">
                <thead><button id="deleteAllBtn" class="btn btn-danger mt-2">Delete All</button>
                    <tr>
                        <th><input type="checkbox" id="selectAll"></th>
                        <th>{{ __('cms.brands.id') }}</th>
                        <th>Series</th>
                        <th>{{ __('cms.brands.name') }}</th>
                        <th>Image</th>
                        <th>Sequence</th>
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
            <div class="modal-body"> {{ __('cms.brands.confirm_delete') }}</div>
            <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('cms.brands.massage_cancel') }}</button>
            <button type="button" class="btn btn-danger" id="confirmDeleteBrand">{{ __('cms.brands.massage_delete') }}</button>
            </div>
        </div>
        </div>
    </div>
    <!-- End Delete Modal -->
    <div class="modal fade" id="filterModals" tabindex="-1" aria-labelledby="filterModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title" id="filterModalLabel">Filter Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>



                <div class="modal-body">
                    <div class="mb-3">
                        <select id="category_id" name="category_id" class="form-control">
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                            <option value="{{ $category->id }}">
                                {{ $category->translation->name ?? '—' }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <select id='brand_id' name="brand_id" class="form-control">
                            <option value="">Select Brand</option>
                        </select>
                    </div>
                    {{-- <div class="mb-3">
                        <select id='model_id' name="model_id" class="form-control">
                            <option value="">Select Model</option>
                        </select>
                    </div> --}}

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button class="btn btn-success" id="filterBtn" data-bs-dismiss="modal">Filter</button>
                </div>

            </div>
        </div>
    </div>
@endsection

@section('js')
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    {{-- Bootstrap & jQuery --}}
    {{-- <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script> --}}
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

        $('#category_id').on('change', function() {
            var category_id = $(this).val();

            if(category_id) {
            $.ajax({
            url: '{{ route('admin.brands.getbrand', ':id') }}'.replace(':id', category_id),
            type: 'GET',
            dataType: 'json',
            success: function(data) {
            $('#brand_id').empty();
            $('#brand_id').append('<option value="">Select Brand</option>');
            $.each(data, function(key, value) {
            $('#brand_id').append('<option value="'+ key +'">'+ value +'</option>');
            });
            }
            });
            } else {
            $('#brand_id').empty();
            $('#brand_id').append('<option value="">Select Brand</option>');
            }
        });




        var category_id = $('#category_id').val();
        var brand_id = $('#brand_id').val();

      var table =  $('#brands-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('admin.models.getData') }}",
                type: 'GET',
                data: function(d) {
                    d.category_id =$('#category_id').val(),
                    d.brand_id = $('#brand_id').val(),
                    d._token = "{{ csrf_token() }}";

                }
            },
            columns: [
                { data: 'checkbox', orderable: false, searchable: false },
                { data: 'id', name: 'id' },
                { data: 'series', name: 'series' },
                { data: 'slug', name: 'slug' },
                {
                    data: 'logo_url',
                    render: function(data) {
                        if (data) {
                            var logoPath = data.startsWith('http') ? data : '/storage/' + data;
                            return '<img src="' + logoPath + '" alt="Logo" width="50">';
                        } else {
                            return 'No Logo';
                        }
                    }
                },
                { data: 'sequence', name: 'sequence' },
                {
                    data: 'status',
                    name: 'status',
                    render: function(data, type, row) {
                        // Render a toggle switch based on the status value
                        var isChecked = data ? 'checked' : ''; // If active, checked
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
                        var editUrl = '{{ route("admin.models.edit", ":id") }}'.replace(':id', row.id);
                        var editBtn = '<span class="border border-edit dt-trash rounded-3 d-inline-block" ><a href="' + editUrl + '" class=""><i class="bi bi-pencil-fill pencil-edit-color"></i></a></span>';
                        var deleteBtn = '<span class="border border-danger dt-trash rounded-3 d-inline-block" onclick="deleteBrand(' + row.id + ')"> <i class="bi bi-trash-fill text-danger"></i> </span>';
                        return editBtn + ' ' + deleteBtn;
                    }
                }
            ],
            pageLength: 10,
            language: @json($datatableLang)
        });

        $('#filterBtn').on('click', function(e) {
        table.ajax.reload();
        });
        let modal = document.getElementById("filtermodals");
        if (modal) {
        modal.style.display = "none";
        }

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
        url: "{{ route('admin.models.destroyall') }}",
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

        // Handle toggle switch (activate/deactivate status)
        $(document).on('change', '.toggle-status', function() {
            var brandId = $(this).data('id');
            var isActive = $(this).prop('checked') ? 1 : 0; // 1 for active, 0 for inactive
            $.ajax({
                url: '{{ route('admin.models.updateStatus') }}',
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
                    url: '{{ route('admin.models.destroy', ':id') }}'.replace(':id', brandToDeleteId),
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
                        console.log('Error deleting brand!');
                        $('#deleteBrandModal').modal('hide');
                    }
                });
            }
        });
    }

</script>
@endsection

