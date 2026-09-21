
@extends('admin.layouts.admin')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="{{ asset('vendor/laravel-filemanager/js/lfm.js') }}"></script>
<script src="{{ asset('vendor/laravel-filemanager/js/stand-alone-button.js') }}"></script>

@section('content')
    <div class="card mt-4">
        <div class="card-header card-header-bg text-white">
            <h6 class="d-flex align-items-center mb-0 dt-heading">Edit Slider</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.banners.update', $banner->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="form-group">
                    <label for="type">Slider Name</label>
                    <input id="name" class="form-control" type="text" name="name" value="{{ $banner->name}}" required>

                </div>
                <div class="form-group">
                    <label for="type">Slider Url</label>
                    <input id="url" class="form-control" type="text" name="url" value="{{ $banner->url}}" required>

                </div>

                <div class="form-group">
                    <label for="type">Sequence</label>
                    <input id="sequence" class="form-control" type="number" name="sequence" value="{{ $banner->sequence}}" required>
                </div>

                <div id="languages-container" class="mt-4">
                    <label class="form-label mt-2">{{ __('cms.banners.image') }} </label>
                        <div class="input-group">
                            <span class="input-group-btn">
                                <a id="lfm" data-input="thumbnail" data-preview="holder" class="btn btn-primary text-white">
                                    <i class="fa fa-picture-o"></i> Choose
                                </a>
                            </span>
                            <input id="thumbnail" class="form-control" type="text" name="image" value="{{ !empty($banner->image) ? $banner->image : ''  }}" required>
                        </div>
                        <div id="holder" style="margin-top:15px;max-height:100px;"><img id="image_preview_img_en" src="{{ !empty($banner->image) ? $banner->image : asset('images/placeholder.png') }}"
                            alt="{{ __('cms.banners.image_preview') }}" class="img-thumbnail" style="max-width: 100px;" required></div>






                        <div id="holder" style="margin-top:15px;max-height:100px;">
                            <img src="{{ old('image', $model->image ?? '') ? asset(old('image', $model->image ?? '')) : '' }}" id="preview"
                                style="max-width:200px;">
                        </div>
                    </div>


                <button type="submit" class="btn btn-primary mt-3">{{ __('cms.banners.save') }}</button>
                <a href="{{ route('admin.banners.index') }}" class="btn btn-secondary mt-3">{{ __('cms.banners.button_back') }}</a>
            </form>
        </div>
    </div>
    <script>
       $('#lfm').filemanager('image',"{{env('APP_URL') }}");
    </script>
<script>
function updateFileName(input, langCode) {
    let fileNameSpan = document.getElementById('file-name-' + langCode);
    fileNameSpan.textContent = input.files.length > 0 ? input.files[0].name : '{{ __("cms.banners.no_file_chosen") }}';
}

function previewImage(input, langCode) {
    let previewDiv = document.getElementById('image_preview_' + langCode);
    let previewImg = document.getElementById('image_preview_img_' + langCode);
    if (input.files && input.files[0]) {
        let reader = new FileReader();
        reader.onload = function (e) {
            previewImg.src = e.target.result;
            previewDiv.style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}

</script>

@endsection
