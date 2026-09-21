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
            <form action="{{ isset($model) ? route('admin.models.update', $model->id) : route('admin.models.store') }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf
                @if(isset($model))
                    @method('PUT')
                @endif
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

                                <div class="tab-pane fade show active" id="en" role="tabpanel">
                                    <div class="row mt-4">

                                        <div class="col-md-4">
                                            <label class="form-label">Choose Service</label>
                                            <select name="category_id" class="form-control">
                                            @foreach($categories as $category)
                                                <option value="{{ $category->id }}" {{ $category->id == old('category_id', $model->category) ? 'selected' : ''
                                                    }}>{{ $category->translation->name ?? '—' }}</option>
                                                @endforeach
                                            </select>

                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Series</label>
                                            <input type="text" name="series" class="form-control" value="{{ old('series', $model->series) }}">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">{{ __('cms.products.brand') }}</label>
                                            <select name="brand_id" class="form-control">

                                                <option value="">{{ __('cms.products.no_brand') }}</option>
                                                @foreach($brands as $brand)

                                                <option value="{{ $brand->id }}" {{ $brand->id == old('brand_id', $model->brand) ? 'selected' : ''
                                                    }}>{{ $brand->slug ?? '—' }}</option>



                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <label class="form-label">{{ __('cms.brands.name') }} </label>
                                    <input type="text" name="name"
                                           class="form-control"
                                           value="{{$model->slug ?? '' }}">

                                           <label class="form-label">Sequence </label>
                                            <input type="number" name="sequence"
                                                class="form-control @error('translations.en.name') is-invalid @enderror" value="{{ $model->sequence ?? '' }}">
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
                                                    <input id="thumbnail" class="form-control" type="text" name="image" value="{{$model->logo_url}}" >
                                                </div>
                                                <div id="holder" style="margin-top:15px;max-height:100px;"></div>

                                    {{-- <label class="form-label">{{ __('cms.brands.description') }} (en)</label>
                                    <textarea name="translations[en][description]"
                                              class="form-control ck-editor-multi-languages">{{ old('translations.en.description', $brand->translations->firstWhere('locale',en)->description ?? '') }}</textarea>
                                </div> --}}

                        </div>
                        <div class="col-md-6">
                            <div class="form-group">

                                @if(isset($model) && $model->logo_url)
                                    <div class="mt-2" id="logo_preview">
                                        <img id="logo_preview_img" src="{{ $model->logo_url }}" alt="Logo" class="img-thumbnail" width="100">
                                    </div>
                                @endif
                                @error('logo_url')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                </div>
                <button type="submit" class="mt-3 btn btn-primary">
                    {{ isset($brand) ? __('cms.brands.update') : __('cms.brands.create') }}
                </button>
            </form>
        </div>
    </div>
    <script>
        $('#lfm').filemanager('image',"{{env('APP_URL') }}");
    </script>
@endsection
@section('js')
<script>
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
    document.querySelectorAll('.ck-editor-multi-languages').forEach((element) => {
        ClassicEditor
            .create(element)
            .catch(error => {
                console.error(error);
            });
    });
</script>
@endsection
