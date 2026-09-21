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
        <form id="categoryForm" action="{{ route('admin.categories.store') }}" method="POST"
            enctype="multipart/form-data">
            @csrf

            <div class="row">

                <div class="tab-content mt-3" id="languageTabContent">
                    @foreach($activeLanguages as $language)
                    <div class="tab-pane fade show {{ $loop->first ? 'active' : '' }}" id="{{ $language->name }}"
                        role="tabpanel">

                        {{-- Name --}}
                        <label class="form-label">Service Name </label>
                        <input type="text" name="translations[{{ $language->code }}][name]"
                            class="form-control @error('translations.'.$language->code.'.name') is-invalid @enderror"
                            value="{{ old('translations.' . $language->code . '.name') }}">
                        @error('translations.'.$language->code.'.name')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <label class="form-label">Sequence </label>
                        <input type="number" name="translations[{{ $language->code }}][sequence]"
                            class="form-control @error('translations.'.$language->code.'.name') is-invalid @enderror"
                            value="{{ old('translations.' . $language->code . '.name') }}">
                        @error('translations.'.$language->code.'.name')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        {{-- Description --}}
                        {{-- <label class="form-label mt-2">{{ __('cms.categories.description') }} ({{ $language->code
                            }})</label>
                        <textarea id="description_{{ $language->code }}"
                            name="translations[{{ $language->code }}][description]"
                            class="form-control ck-editor-multi-languages @error('translations.'.$language->code.'.description') is-invalid @enderror">{{ old('translations.' . $language->code . '.description') }}</textarea>
                        @error('translations.'.$language->code.'.description')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror --}}

                        {{-- Image --}}




                        <label class="form-label mt-2">{{ __('cms.categories.image') }} </label>
                        <div class="custom-file">
                            <div class="input-group">
                                <span class="input-group-btn">
                                    <a id="lfm" data-input="thumbnail" data-preview="holder"
                                        class="btn btn-primary text-white">
                                        <i class="fa fa-picture-o"></i> Choose
                                    </a>
                                </span>
                                <input id="thumbnail" class="form-control" type="text" name="translations[{{ $language->code }}][image]">
                            </div>
                            <div id="holder" style="margin-top:15px;max-height:100px;"></div>


                            {{-- <input type="file" id="image_file_{{ $language->code }}"
                                name="translations[{{ $language->code }}][image]" accept="image/*"
                                class="form-control d-none @error('translations.'.$language->code.'.image') is-invalid @enderror"
                                onchange="previewImage(this, '{{ $language->code }}')"> --}}
                        </div>

                        {{-- Hidden base64 --}}


                        @error('translations.'.$language->code.'.image')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    @endforeach
                </div>
            </div>

            <button type="submit" class="mt-3 btn btn-primary">
                {{ __('cms.categories.button') }}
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
    document.addEventListener("DOMContentLoaded", function () {
    @if ($errors->any())
        var firstErrorElement = document.querySelector('.is-invalid');
        if (firstErrorElement) {
            var tabPane = firstErrorElement.closest('.tab-pane');
            if (tabPane) {
                var tabId = tabPane.getAttribute('id');
                var triggerEl = document.querySelector(`button[data-bs-target="#${tabId}"]`);
                if (triggerEl) {
                    var tab = new bootstrap.Tab(triggerEl);
                    tab.show();
                }
            }
        }
    @endif
});
</script>
{{-- <script src="https://cdn.ckeditor.com/ckeditor5/36.0.1/classic/ckeditor.js"></script>
<script>
    const LANG_CODES = {!! json_encode($activeLanguages->pluck('code')) !!};
const CKEDITORS = {};

document.querySelectorAll('.ck-editor-multi-languages').forEach((el) => {
    const id = el.id;
    ClassicEditor.create(el)
        .then(editor => {
            CKEDITORS[id] = editor;
        })
        .catch(error => {
            console.error('CKEditor init error', error);
        });
});

function previewImage(input, langCode) {
    var file = input.files[0];
    var previewElement = document.getElementById('image_preview_' + langCode);
    var previewImage = document.getElementById('image_preview_img_' + langCode);
    var hiddenInput = document.getElementById('image_base64_' + langCode);

    if (file) {
        var reader = new FileReader();
        reader.onload = function(e) {
            previewElement.style.display = 'block';
            previewImage.src = e.target.result;
            hiddenInput.value = e.target.result;
        };
        reader.readAsDataURL(file);
    } else {
        previewElement.style.display = 'none';
        hiddenInput.value = '';
    }
}

function base64ToFile(dataurl, baseName) {
    if (!dataurl || dataurl.indexOf(',') === -1) throw new Error('Invalid base64 data');
    var arr = dataurl.split(',');
    var mimeMatch = arr[0].match(/data:(.*);base64/);
    if (!mimeMatch) throw new Error('Invalid mime in base64 data');
    var mime = mimeMatch[1];
    var ext = mime.split('/')[1].split('+')[0];
    if (ext === 'jpeg') ext = 'jpg';
    var bstr = atob(arr[1]);
    var n = bstr.length;
    var u8arr = new Uint8Array(n);
    for (var i = 0; i < n; i++) {
        u8arr[i] = bstr.charCodeAt(i);
    }
    var filename = baseName + '.' + ext;
    return new File([u8arr], filename, { type: mime });
}

document.getElementById('categoryForm').addEventListener('submit', function (e) {
    for (const code of LANG_CODES) {
        const textareaId = 'description_' + code;
        const editor = CKEDITORS[textareaId];
        if (editor) {
            const textarea = document.getElementById(textareaId);
            if (textarea) textarea.value = editor.getData();
        }
    }

    for (const code of LANG_CODES) {
        const fileInput = document.getElementById('image_file_' + code);
        const base64Input = document.getElementById('image_base64_' + code);

        if (fileInput && fileInput.files.length === 0 && base64Input && base64Input.value) {
            try {
                const f = base64ToFile(base64Input.value, 'image_' + code);
                const dataTransfer = new DataTransfer();
                dataTransfer.items.add(f);
                fileInput.files = dataTransfer.files;
            } catch (err) {
                console.error('base64 -> File conversion failed for', code, err);
            }
        }
    }
});
</script>
@endsection --}}
