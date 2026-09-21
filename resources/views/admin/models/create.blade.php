@extends('admin.layouts.admin')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="{{ asset('vendor/laravel-filemanager/js/lfm.js') }}"></script>
<script src="{{ asset('vendor/laravel-filemanager/js/stand-alone-button.js') }}"></script>
@section('content')
    <div class="card mt-4">
        <div class="card-header card-header-bg text-white">
            <h6 class="d-flex align-items-center mb-0 dt-heading">Models
            </h6>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.models.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <div class="row">


                        <div class="tab-content mt-3" id="languageTabContent">

                                <div class="tab-pane fade show {{'en' ? 'active' : '' }}" id="en" role="tabpanel">
                                    <div class="row mt-4">
                                            <div class="col-md-4">
                                                <label class="form-label">{{ __('cms.products.category') }}</label>
                                                <select id="category_id" name="category_id" class="form-control" required>
                                                    @foreach($categories as $category)
                                                    <option value="{{ $category->id }}" {{ old('category_id')==$category->id ? 'selected' : '' }}>
                                                        {{ $category->translation->name ?? '—' }}
                                                    </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Series</label>
                                                <input type="text" name="series" class="form-control" value="{{ old('series') }}">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">{{ __('cms.products.brand') }}</label>
                                               <select id='brand_id' name="brand_id" class="form-control" required>
                                                <option value="">Select</option>
                                            </select>
                                            </div>
                                        </div>



                                    <label class="form-label">{{ __('cms.brands.name') }} </label>
                                    <input type="text" name="name" class="form-control @error("
                                        translationsenname") is-invalid @enderror"
                                    value="{{ old("translationsenname") }}" required>


                                   <label class="form-label">Sequence </label>
                                    <input type="number" name="sequence"
                                        class="form-control @error('translations.en.name') is-invalid @enderror"
                                        value="{{ old('translations.en.name') }}" required>
                                    @error('translations.en.name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror

                                    <label class="form-label mt-2">{{ __('cms.categories.image') }} </label>
                                    <div class="custom-file">
                                        <div class="input-group">
                                            <span class="input-group-btn">
                                                <a id="lfm" data-input="thumbnail" data-preview="holder" class="btn btn-primary text-white">
                                                    <i class="fa fa-picture-o"></i> Choose
                                                </a>
                                            </span>
                                            <input id="thumbnail" class="form-control" type="text" name="image" required>
                                        </div>
                                        <div id="holder" style="margin-top:15px;max-height:100px;"></div>


                                </div>

                        </div>

                        {{-- <div class="col-md-6">
                            <div class="form-group">
                                <label for="logo_url">{{ __('cms.brands.logo') }}</label>
                                <div class="custom-file">
                                    <label class="btn btn-primary" for="logo_file">{{ __('cms.brands.choose_file') }}</label>
                                    <input type="file" name="logo_url" accept="image/*" class="form-control d-none" id="logo_file">
                                </div>
                                <div class="mt-2" id="logo_preview" style="display:none;">
                                    <img id="logo_preview_img" src="" alt="selected logo" class="img-thumbnail" width="100">
                                </div>
                                @error('logo_url')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div> --}}
                </div>
                <button type="submit" class="mt-3 btn btn-primary">{{ __('cms.brands.create') }}</button>
            </form>
        </div>
    </div>
    <script>
        $('#lfm').filemanager('image',"{{env('APP_URL') }}");
    </script>
@endsection
@section('js')
<script>
      $(document).ready(function () {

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

    });

    // Add an event listener to the file input field for detecting changes
    document.getElementById('logo_file').addEventListener('change', function(event) {
        var file = event.target.files[0];
        var previewElement = document.getElementById('logo_preview');
        var previewImage = document.getElementById('logo_preview_img');

        if (file) {
            var reader = new FileReader();
            reader.onload = function(e) {
                previewElement.style.display = 'block';
                previewImage.src = e.target.result;
            };
            reader.readAsDataURL(file);
        } else {
            previewElement.style.display = 'none';
        }
    });
</script>
<script src="https://cdn.ckeditor.com/ckeditor5/36.0.1/classic/ckeditor.js"></script>
<script>
    // Select all elements with the class 'ck-editor-multi-languages' and apply CKEditor to each
    document.querySelectorAll('.ck-editor-multi-languages').forEach((element) => {
        ClassicEditor
            .create(element)
            .catch(error => {
                console.error(error);
            });
    });
</script>
@endsection
