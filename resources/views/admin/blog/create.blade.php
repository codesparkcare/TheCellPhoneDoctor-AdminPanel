@extends('admin.layouts.admin')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="{{ asset('vendor/laravel-filemanager/js/lfm.js') }}"></script>
<script src="{{ asset('vendor/laravel-filemanager/js/stand-alone-button.js') }}"></script>
@section('content')
    <div class="card mt-4">
        <div class="card-header card-header-bg text-white">
            <h6 class="d-flex align-items-center mb-0 dt-heading">Create Blog</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.blog.store') }}" method="POST" enctype="multipart/form-data">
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

                {{-- Banner type --}}
                <div class="form-group">
                    <label for="type">Blog Name</label>
                    <input id="name" class="form-control" type="text" name="name" required>

                </div>
                <div class="form-group">
                    <label for="type">Blog Url</label>
                    <input id="url" class="form-control" type="text" name="url" required>

                </div>
                <div class="form-group">
                    <label for="type">Sequence</label>
                    <input id="sequence" class="form-control" type="number" name="sequence" required>

                </div>

                <div id="languages-container" class="mt-4">

                    <div class="input-group">
                        <span class="input-group-btn">
                            <a id="lfm" data-input="thumbnail" data-preview="holder" class="btn btn-primary text-white">
                                <i class="fa fa-picture-o"></i> Choose
                            </a>
                        </span>
                        <input id="thumbnail" class="form-control" type="text" name="image" required>
                    </div>
                    <div id="holder" style="margin-top:15px;max-height:100px;"></div>

                <div id="holder" style="margin-top:15px;max-height:100px;">
                    <img src="{{ old('image', $model->image ?? '') ? asset(old('image', $model->image ?? '')) : '' }}" id="preview"
                        style="max-width:200px;">
                </div>
                </div>
                <div class="form-group">
                    <label for="type">Discription</label>
                    <textarea id="description" class="form-control" type="text" name="description" required></textarea>

                </div>

                <button type="submit" class="btn btn-primary mt-3">Save
            </form>
        </div>
    </div>


<script>
   $('#lfm').filemanager('image',"{{env('APP_URL') }}");
</script>
    <script>
        // function updateFileName(input, langCode) {
        //     let fileNameSpan = document.getElementById('file-name-' + langCode);
        //     let hiddenFileName = document.getElementById('hidden_image_name_' + langCode);

        //     if (input.files.length > 0) {
        //         fileNameSpan.textContent = input.files[0].name;
        //         hiddenFileName.value = input.files[0].name;
        //     } else {
        //         fileNameSpan.textContent = '{{ __("cms.banners.no_file_chosen") }}';
        //         hiddenFileName.value = '';
        //     }
        // }

        // function previewImage(input, langCode) {
        //     let previewDiv = document.getElementById('image_preview_' + langCode);
        //     let previewImg = document.getElementById('image_preview_img_' + langCode);
        //     let hiddenBase64 = document.getElementById('hidden_image_base64_' + langCode);

        //     if (input.files && input.files[0]) {
        //         let reader = new FileReader();
        //         reader.onload = function (e) {
        //             previewImg.src = e.target.result;
        //             previewDiv.style.display = 'block';
        //             hiddenBase64.value = e.target.result;
        //         };
        //         reader.readAsDataURL(input.files[0]);
        //     } else {
        //         previewDiv.style.display = 'none';
        //         hiddenBase64.value = '';
        //     }
        // }
    </script>
@endsection
