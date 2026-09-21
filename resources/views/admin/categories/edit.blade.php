@extends('admin.layouts.admin')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="{{ asset('vendor/laravel-filemanager/js/lfm.js') }}"></script>
<script src="{{ asset('vendor/laravel-filemanager/js/stand-alone-button.js') }}"></script>
@section('content')
    <div class="card mt-4">
        <div class="card-header card-header-bg text-white">
            <h6 class="d-flex align-items-center mb-0 dt-heading">Service</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Display Validation Errors -->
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
                        @foreach($activeLanguages as $language)
                            @php
                                $translation = $category->translations->where('language_code', $language->code)->first();
                            @endphp
                            <div class="tab-pane fade show {{ $loop->first ? 'active' : '' }}"
                                 id="{{ $language->name }}"
                                 role="tabpanel">

                                <!-- Name Field -->
                                <label class="form-label">Name </label>
                                <input type="text"
                                       name="translations[{{ $language->code }}][name]"
                                       class="form-control @error('translations.{{ $language->code }}.name') is-invalid @enderror"
                                       value="{{ $translation->name ?? '' }}"
                                       >
                                @error('translations.{{ $language->code }}.name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                                <label class="form-label">Sequence </label>
                                <input type="number" name="translations[{{ $language->code }}][sequence]"
                                    class="form-control @error('translations.'.$language->code.'.name') is-invalid @enderror"
                                    value="{{ $translation->sequence ?? '' }}">
                                @error('translations.'.$language->code.'.name')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <!-- Description Field -->
                                {{-- <label class="form-label mt-2">{{ __('cms.categories.description') }} ({{ $language->code }})</label>
                                <textarea name="translations[{{ $language->code }}][description]"
                                          class="form-control ck-editor-multi-languages @error('translations.{{ $language->code }}.description') is-invalid @enderror">
                                    {{ $translation->description ?? '' }}
                                </textarea>
                                @error('translations.{{ $language->code }}.description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror --}}

                                <!-- Image Upload Field -->
                                <label class="form-label mt-2">{{ __('cms.categories.image') }} </label>
                                <div class="custom-file">
                                   <div class="input-group">
                                        <span class="input-group-btn">
                                            <a id="lfm" data-input="thumbnail" data-preview="holder" class="btn btn-primary text-white">
                                                <i class="fa fa-picture-o"></i> Choose
                                            </a>
                                        </span>
                                        <input id="thumbnail" class="form-control" type="text" name="translations[{{ $language->code }}][image]" value="{{ $translation->image_url ?? '' }}">
                                    </div>
                                    <div id="holder" style="margin-top:15px;max-height:100px;">

                                        <img id="image_preview_img_{{ $language->code }}"
                                            src="{{ $translation->image_url ?? '' }}" alt=""
                                            class="img-thumbnail" style="max-width: 200px;">
                                    </div>
                                </div>

                                <!-- Image Preview -->
                                <div id="image_preview_en" class="mt-2"
                                     style="{{ isset($translation->image_url) ? 'display: block;' : 'display: none;' }}">

                                </div>

                                @error('translations.{{ $language->code }}.image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                            </div>
                        @endforeach
                    </div>
                </div>

                <button type="submit" class="mt-3 btn btn-primary">{{ cms_translate('categories.button') }}</button>
            </form>
        </div>
    </div>
    <script>
        $('#lfm').filemanager('image',"{{env('APP_URL') }}");
    </script>
@endsection

@section('js')

<script src="https://cdn.ckeditor.com/ckeditor5/36.0.1/classic/ckeditor.js"></script>
<script>
    function previewImage(input, langCode) {
        var file = input.files[0];
        var previewElement = document.getElementById('image_preview_' + langCode);
        var previewImage = document.getElementById('image_preview_img_' + langCode);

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
    }

    document.querySelectorAll('.ck-editor-multi-languages').forEach((element) => {
        ClassicEditor
            .create(element)
            .catch(error => {
                console.error(error);
            });
    });
</script>
@endsection

