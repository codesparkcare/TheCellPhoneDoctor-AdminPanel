@extends('admin.layouts.admin')

@section('css')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    {{-- <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-toggle/2.2.2/css/bootstrap-toggle.min.css" rel="stylesheet"> --}}
    {{-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"> --}}
@endsection

@section('content')
<button type="button" class="btn btn-info"><a
        class="nav-link {{ Route::currentRouteName() == 'admin.products.create' ? 'active' : '' }}"
        href="{{ route('admin.products.create') }}">Create Grouping </a></button>

        <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#importModal">
            Import Excel File
        </button>

        <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#filterModals">
            Filter
        </button>
        
        <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#spareFilterModal">
            Spare Filter
        </button>


<div class="card mt-4">

    <div class="card-header card-header-bg text-white">
        <h6 class="d-flex align-items-center mb-0 dt-heading">Manage Spare Options</h6>
    </div>
    <div class="card-body">
        <table id="products-table" class="table table-bordered mt-4">
            <thead><button id="deleteAllBtn" class="btn btn-danger mt-2">Delete All</button>
                <tr>
                    <th><input type="checkbox" id="selectAll"></th>
                    <th>{{ __('cms.products.id') }}</th>
                    <th>Brand</th>
                    <th>Product</th>
                    <th>Spare Title</th>
                    <th>Sequence</th>
                    <th>{{ __('cms.products.status') }}</th>
                    <th>{{ __('cms.products.action') }}</th>
                </tr>
            </thead>
        </table>
    </div>
</div>

<div class="modal fade" id="deleteProductModal" tabindex="-1" aria-labelledby="deleteProductModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteProductModalLabel">{{ __('cms.products.confirm_delete') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">{{ __('cms.products.delete_confirmation') }}</div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('cms.products.cancel') }}</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteProduct">{{ __('cms.products.delete') }}</button>
            </div>
        </div>
    </div>
</div>



<div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="importModalLabel">Import Users from Excel</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="importForm" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">

                    <div class="mb-3">
                        <label for="file" class="form-label">Choose Excel File</label>
                        <input type="file" name="file" id="file" class="form-control" accept=".xlsx, .csv, .xls"
                            required>
                    </div>

                    {{-- Spinner --}}
                    <div id="spinner" class="text-center d-none">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Importing...</span>
                        </div>
                        <p class="mt-2">Importing, please wait...</p>
                    </div>

                    {{-- Progress bar --}}
                    <div class="progress mt-3 d-none" id="progressWrapper">
                        <div id="progressBar" class="progress-bar progress-bar-striped progress-bar-animated"
                            role="progressbar" style="width: 0%;">0%</div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success" id="importBtn">Import</button>
                </div>
            </form>
        </div>
    </div>
</div>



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
                            <option value="{{ $category->id }}" >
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
                    <div class="mb-3">
                       <select id='model_id' name="model_id" class="form-control">
                            <option value="">Select Model</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <select id="spare_id" name="spareTitle" class="form-control">
                            <option value="">Select Spare</option>
                            @foreach($spares as $spare)
                            <option value="{{ $spare->id }}" {{ old('spareTitle')==$spare->id ? 'selected' : '' }}>
                                {{ $spare->title ?? '—' }}
                            </option>
                            @endforeach
                        </select>
                    </div>


                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button class="btn btn-success" id="filterBtn" data-bs-dismiss="modal">Filter</button>
                </div>

        </div>
    </div>
</div>

<div class="modal fade" id="spareFilterModal" tabindex="-1" aria-labelledby="spareFilterModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="spareFilterModalLabel">Spare Filter</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <div class="mb-3">
                    <select id="spare_filter_category_id" class="form-control">
                        <option value="">Select Category</option>
                        @foreach($categories as $category)
                        <option value="{{ $category->id }}">
                            {{ $category->translation->name ?? '—' }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <select id="spare_filter_brand_id" class="form-control">
                        <option value="">Select Brand</option>
                    </select>
                </div>
                <div class="mb-3">
                    <select id="spare_filter_spare_id" class="form-control">
                        <option value="">Select Spare</option>
                        @foreach($spares as $spare)
                        <option value="{{ $spare->id }}">
                            {{ $spare->title ?? '—' }}
                        </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button class="btn btn-success" id="btnSpareFilterSubmit" data-bs-dismiss="modal">Filter</button>
            </div>

        </div>
    </div>
</div>

@endsection
{{-- Bootstrap & jQuery --}}
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    $(function() {
            $('#importForm').on('submit', function(e) {
                e.preventDefault();

                let formData = new FormData(this);
                $('#importBtn').prop('disabled', true);
                $('#spinner').removeClass('d-none');
                $('#progressWrapper').removeClass('d-none');

                $.ajax({
                    xhr: function() {
                        let xhr = new window.XMLHttpRequest();
                        xhr.upload.addEventListener("progress", function(evt) {
                            if (evt.lengthComputable) {
                                let percent = Math.round((evt.loaded / evt.total) * 100);
                                $('#progressBar').css('width', percent + '%').text(percent + '%');
                            }
                        }, false);
                        return xhr;
                    },
                    url: "{{ route('admin.products.import') }}",
                    method: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        $('#importBtn').prop('disabled', false);
                        $('#spinner').addClass('d-none');
                        $('#progressWrapper').addClass('d-none');
                        $('#importModal').modal('hide');
                        $('.modal-backdrop').addClass('d-none');


                        $('#products-table').DataTable().ajax.reload();
                        toastr.success('Data Imported successful!', "Success", {
                        closeButton: true,
                        progressBar: true,
                        positionClass: "toast-top-right",
                        timeOut: 5000
                        });

                        // $('#alertMessage')
                        //     .removeClass('d-none alert-danger')
                        //     .addClass('alert-success')
                        //     .text(response.message || 'Import successful!');
                    },
                    error: function(xhr) {

                        $('#importBtn').prop('disabled', false);
                        $('#spinner').addClass('d-none');
                        $('#progressWrapper').addClass('d-none');

                        toastr.error('Import failed! Check your file format.', "Error", {
                        closeButton: true,
                        progressBar: true,
                        positionClass: "toast-top-right",
                        timeOut: 5000
                        });

                        // $('#alertMessage')
                        //     .removeClass('d-none alert-success')
                        //     .addClass('alert-danger')
                        //     .text(xhr.responseJSON?.message || 'Import failed! Check your file format.');
                    }
                });
            });
        });
</script>
@section('js')
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
@php
    $datatableLang = __('cms.datatables');
@endphp

@if (session('success'))
<script>
    toastr.success("{{ session('success') }}", "{{ __('cms.products.success') }}", {
        closeButton: true,
        progressBar: true,
        positionClass: "toast-top-right",
        timeOut: 5000
    });
</script>
@endif

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-toggle/2.2.2/js/bootstrap-toggle.min.js"></script>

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
        url: "{{ route('admin.products.destroyall') }}",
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


        $('#brand_id').on('change', function() {
        var brand_id = $(this).val();
        var category_id = $('#category_id').val();

        if(brand_id) {
        $.ajax({
        url: '{{ route('admin.models.getmodels') }}',
        type: 'GET',
        data: {
        category_id: category_id,
        brand_id: brand_id
        },
        dataType: 'json',
        success: function(data) {
        $('#model_id').empty();
        $('#model_id').append('<option value="">Select</option>');
        $.each(data, function(key, value) {
        $('#model_id').append('<option value="'+ key +'">'+ value +'</option>');
        });
        }
        });
        } else {
        $('#model_id').empty();
        $('#model_id').append('<option value="">Select</option>');
        }
        });

        var category_id = $('#category_id').val();
        var brand_id = $('#brand_id').val();
        var model_id = $('#model_id').val();
        var spare_id = $('#spare_id').val();

        $('#spare_filter_category_id').on('change', function() {
            var category_id = $(this).val();

            if(category_id) {
                $.ajax({
                    url: '{{ route('admin.brands.getbrand', ':id') }}'.replace(':id', category_id),
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#spare_filter_brand_id').empty();
                        $('#spare_filter_brand_id').append('<option value="">Select Brand</option>');
                        $.each(data, function(key, value) {
                            $('#spare_filter_brand_id').append('<option value="'+ key +'">'+ value +'</option>');
                        });
                    }
                });
            } else {
                $('#spare_filter_brand_id').empty();
                $('#spare_filter_brand_id').append('<option value="">Select Brand</option>');
            }
        });
        
        var activeFilter = 'default';
        var table = $('#products-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('admin.products.data') }}",
                type: 'POST',
                data: function(d) {
                    if (activeFilter === 'spare') {
                        d.category_id = $('#spare_filter_category_id').val();
                        d.brand_id = $('#spare_filter_brand_id').val();
                        d.model_id = '';
                        d.spare_id = $('#spare_filter_spare_id').val();
                    } else {
                        d.category_id = $('#category_id').val();
                        d.brand_id = $('#brand_id').val();
                        d.model_id = $('#model_id').val();
                        d.spare_id = $('#spare_id').val();
                    }
                    d._token = "{{ csrf_token() }}";
                }
            },
            columns: [
                { data: 'checkbox', orderable: false, searchable: false },
                { data: 'id', name: 'id' },
                { data: 'brand', name: 'brand' },
                { data: 'product', name: 'product' },
                { data: 'spare', name: 'spare' },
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
                        var editUrl = '{{ route("admin.products.edit", ":id") }}'.replace(':id', row.id);
                        var editBtn = '<span class="border border-edit dt-trash rounded-3 d-inline-block"><a href="' + editUrl + '"><i class="bi bi-pencil-fill pencil-edit-color"></i></a></span>';
                        var deleteBtn = '<span class="border border-danger dt-trash rounded-3 d-inline-block" onclick="deleteProduct(' + row.id + ')"><i class="bi bi-trash-fill text-danger"></i></span>';
                        return editBtn + ' ' + deleteBtn;
                    }
                }
            ],
            pageLength: 10,
            language: @json($datatableLang)
        });

        $('#filterBtn').on('click', function(e) {
            activeFilter = 'default';
            table.ajax.reload();
        });
        
        $('#btnSpareFilterSubmit').on('click', function(e) {
            activeFilter = 'spare';
            table.ajax.reload();
        });
        
        let modal = document.getElementById("filtermodals");
        if (modal) {
            modal.style.display = "none";
        }
        let spareModal = document.getElementById("spareFilterModal");
        if (spareModal) {
            spareModal.style.display = "none";
        }
        $(document).on('change', '.toggle-status', function() {
            var productId = $(this).data('id');
            var newStatus = $(this).prop('checked') ? 1 : 0;
            updateProductStatus(productId, newStatus);
        });

    });

    let productToDeleteId = null;

    function deleteProduct(id) {
        productToDeleteId = id;
        $('#deleteProductModal').modal('show');

        $('#confirmDeleteProduct').off('click').on('click', function() {
            if (productToDeleteId !== null) {
                $.ajax({
                    url: '{{ route('admin.products.destroy', ':id') }}'.replace(':id', productToDeleteId),
                    method: 'DELETE',
                    data: {
                        _token: "{{ csrf_token() }}",
                    },
                    success: function(response) {
                        if (response.success) {
                            $('#products-table').DataTable().ajax.reload();
                          toastr.success(response.message, "Success", {
                                closeButton: true,
                                progressBar: true,
                                positionClass: "toast-top-right",
                                timeOut: 5000
                                });
                            $('#deleteProductModal').modal('hide');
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
                        toastr.error('Error deleting product!', "Error", {
                            closeButton: true,
                            progressBar: true,
                            positionClass: "toast-top-right",
                            timeOut: 5000
                        });
                        $('#deleteProductModal').modal('hide');
                    }
                });
            }
        });
    }

    function updateProductStatus(id, status) {
        $.ajax({
            url: '{{ route('admin.products.updateStatus') }}',
            method: 'POST',
            data: {
                _token: "{{ csrf_token() }}",
                id: id,
                status: status
            },
            success: function(response) {
                if (response.success) {
                    $('#products-table').DataTable().ajax.reload();
                    toastr.success(response.message, "Success", {
                        closeButton: true,
                        progressBar: true,
                        positionClass: "toast-top-right",
                        timeOut: 5000
                    });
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
                toastr.error("Error updating product status! Please try again.", "Error", {
                    closeButton: true,
                    progressBar: true,
                    positionClass: "toast-top-right",
                    timeOut: 5000
                });
            }
        });
    }

</script>

@endsection

