@extends('admin.layouts.admin')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="{{ asset('vendor/laravel-filemanager/js/lfm.js') }}"></script>
<script src="{{ asset('vendor/laravel-filemanager/js/stand-alone-button.js') }}"></script>
@section('content')
    <div class="card mt-4">
        <div class="card-header card-header-bg text-white">
            <h6 class="d-flex align-items-center mb-0 dt-heading">Spare
            </h6>
        </div>
        <div class="card-body">
            <form action="{{ isset($spare) ? route('admin.spare.update', $spare->id) : route('admin.spare.store') }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf
                @if(isset($spare))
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


                                    <label class="form-label">{{ __('cms.brands.name') }} </label>
                                    <input type="text" name="name"
                                           class="form-control"
                                           value="{{$spare->title ?? '' }}">

                                           <label class="form-label">Sequence </label>
                                            <input type="number" name="sequence"
                                                class="form-control @error('translations.en.name') is-invalid @enderror" value="{{ $spare->sequence ?? '' }}">
                                            @error('translations.en.name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror

                                            <label class="form-label">Type </label>

                                            <select id="type" name="type" class="form-control">
                                                <option>Select</option>
                                                @foreach($categories as $category)
                                                <option value="{{ $category->id }}" {{ $category->id == old('category_id', $spare->type) ? 'selected' : ''
                                                    }}>{{ $category->translation->name ?? '—' }}</option>
                                                @endforeach
                                            </select>

                                            <label class="form-label mt-2">Home Screen {{ __('cms.categories.image') }} </label>
                                            <div class="custom-file">
                                                <div class="input-group">
                                                    <span class="input-group-btn">
                                                        <a id="lfm" data-input="thumbnail" data-preview="holder" class="btn btn-primary text-white">
                                                            <i class="fa fa-picture-o"></i> Choose
                                                        </a>
                                                    </span>
                                                    <input id="thumbnail" class="form-control" type="text" name="home_image" value="{{$spare->logo_url}}" >
                                                </div>
                                                <div id="holder" style="margin-top:15px;max-height:100px;"><img id="logo_preview_img" src="{{ $spare->logo_url }}" alt="Logo" class="img-thumbnail" width="100"></div>

                                            </div>


                                            <label class="form-label mt-2">{{ __('cms.categories.image') }} </label>
                                            <div class="custom-file">
                                                <div class="input-group">
                                                    <span class="input-group-btn">
                                                        <a id="lfms" data-input="thumbnails" data-preview="holders" class="btn btn-primary text-white">
                                                            <i class="fa fa-picture-o"></i> Choose
                                                        </a>
                                                    </span>
                                                    <input id="thumbnails" class="form-control" type="text" name="image" value="{{$spare->image_url}}">
                                                </div>
                                                <div id="holders" style="margin-top:15px;max-height:100px;"><img id="logo_preview_img" src="{{ $spare->image_url }}" class="img-thumbnail" width="100"></div>
                                            </div>

                                            <div class="form-check mt-3">
                                                <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured" value="1" {{ (old('is_featured') ?? ($spare->is_featured ?? false)) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="is_featured">
                                                    Is Featured (Show on Home Screen)
                                                </label>
                                            </div>
                        {{-- <div class="col-md-6">
                            <div class="form-group">

                                @if(isset($spare) && $spare->logo_url)
                                    <div class="mt-2" id="logo_preview">
                                        <img id="logo_preview_img" src="{{ $spare->logo_url }}" alt="Logo" class="img-thumbnail" width="100">
                                    </div>
                                @endif
                                @error('logo_url')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div> --}}
                </div>
                <button type="submit" class="mt-3 btn btn-primary">
                    {{ isset($brand) ? __('cms.brands.update') : __('cms.brands.create') }}
                </button>
            </form>
        </div>
    </div>
    <script>
        $('#lfm').filemanager('image',"{{env('APP_URL') }}");
        $('#lfms').filemanager('image',"{{env('APP_URL') }}");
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
