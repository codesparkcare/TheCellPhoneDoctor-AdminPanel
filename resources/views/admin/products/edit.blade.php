@extends('admin.layouts.admin')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="{{ asset('vendor/laravel-filemanager/js/lfm.js') }}"></script>
<script src="{{ asset('vendor/laravel-filemanager/js/stand-alone-button.js') }}"></script>
@section('content')

<div class="card mt-4">
    <div class="card-header card-header-bg text-white">
        <h6 class="d-flex align-items-center mb-0 dt-heading">Create Spare Option</h6>
    </div>
    <div class="card-body">
     <form action="{{ isset($product) ? route('admin.products.update', $product->id) : route('admin.products.store') }}"
            method="POST" enctype="multipart/form-data">
            @csrf
            @if(isset($product))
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

            {{-- Category & Brand --}}
            <div class="row mt-4">
                <div class="col-md-6">
                    <label class="form-label">{{ __('cms.products.category') }}</label>
                    <select id="category_id" name="category_id" class="form-control">
                        <option>Select</option>
                       @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ $category->id == old('category_id', $product->category_id) ? 'selected' : ''
                            }}>{{ $category->translation->name ?? '—' }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('cms.products.brand') }}</label>
                    <select id='brand_id' name="brand_id" class="form-control">
                        <option value="">Select</option>

                       @foreach($brands as $brand)
                        <option value="{{ $brand->id }}" {{ $brand->id == old('brand_id', $product->brand_id) ? 'selected' : ''
                            }}>{{ $brand->slug ?? '—' }}</option>
                        @endforeach


                    </select>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-md-6">
                    <label class="form-label">Product</label>
                    <select id='model_id' name="model_id" class="form-control">
                        <option value="">Select</option>
                            @foreach($models as $model)
                            <option value="{{ $model->id }}" {{ $model->id == old('model_id', $product->model_id) ? 'selected' : ''
                                }}>{{ $model->slug ?? '—' }}</option>
                            @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Spare Title</label>
                    <select name="spareTitle" class="form-control">
                        <option value="">Select</option>
                        @foreach($spares as $spare)
                        <option value="{{ $spare->id }}" {{ $spare->id == old('spareTitle', $product->spare_id) ? 'selected' : ''
                        }}>
                            {{ $spare->title ?? '—' }}
                        </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <label class="form-label">Sequence</label>
                <input type="number" name="sequence" class="form-control" value="{{ $product->sequence ?? '' }}" />

            </div>


            {{-- Vendor --}}
            {{-- <div class="row mt-4">
                <div class="col-md-6">
                    <label class="form-label">{{ __('cms.products.vendor') }}</label>
                    <select name="vendor_id" class="form-control" required>
                        <option value="">{{ __('cms.products.select_vendor') }}</option>
                        @foreach($vendors as $vendor)
                        <option value="{{ $vendor->id }}" {{ old('vendor_id')==$vendor->id ? 'selected' : '' }}>
                            {{ $vendor->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
            </div> --}}

            {{-- Variants --}}
            {{-- <div id="variants-wrapper" class="mt-3"></div>

            <div class="d-flex gap-2 mt-3">
                <button type="button" class="btn btn-sm btn-primary" id="add-variant-btn">
                    Add Spare
                </button>
                <button type="button" class="btn btn-sm btn-danger" id="remove-variant-btn" disabled>
                    Remove Spare
                </button>
            </div> --}}

            <div id="Spare-wrapper">
                @foreach ($product->variants as $index => $variant)

                <div class="variant-item mt-4" id="variant_{{ $variant->id }}">
                    <h5>
                       Spare Option {{ $index + 1 }}
                        <button type="button" class="btn btn-danger btn-sm float-end" onclick="removeVariant({{ $variant->id }})">
                            {{ __('cms.products.remove') }}
                        </button>
                    </h5>
                    <div class="row">
                        @php
                        $enTranslation = $variant->translations->firstWhere('language_code', 'en');
                        @endphp

                            <div class="col-md-4">
                                <label>Title</label>
                                <input type="text" name="variants[{{ $index }}][name]" class="form-control" value="{{ $enTranslation->name ?? '' }}"/>
                            </div>
                            <div class="col-md-4">
                                <label>{{ __('cms.products.price') }}</label>
                                <input type="text" step="0.01" name="variants[{{ $index }}][price]" class="form-control" value="{{ $variant->price }}" />
                            </div>
                            <div class="col-md-4 mt-2">
                                <label>Sequence</label>
                                <input type="number" name="variants[{{ $index }}][sequence]" class="form-control" value="{{ $variant->sequence }}" />

                            </div>
                            <div class="col-md-4 mt-2">
                                <label>Description</label>
                                <textarea type="text" name="variants[{{ $index }}][description]" class="form-control" value="{{ $variant->description }}">{{ $variant->description }}</textarea>
                            </div>
                            <div class="col-md-4 mt-2">
                                <label>Discount</label>
                                <input type="number" name="variants[{{ $index }}][discount]" class="form-control"
                                    value="{{ $variant->discount_price }}" />

                            </div>
                            <div class="col-md-4 mt-2">
                                <label>Reqular Price</label>
                                <input type="text" name="variants[{{ $index }}][regular_price]" class="form-control"
                                    value="{{ $variant->regular_price }}" />

                            </div>
                            <div class="col-md-4 mt-2">
                                <label>Warranty</label>
                                <input type="text" name="variants[{{ $index }}][warranty]" class="form-control" value="{{ $variant->warranty }}" />

                            </div>
                            <div class="col-md-4 mt-2">
                                <label>Warranty Discription</label>
                                <textarea type="text" name="variants[{{ $index }}][warranty_discription]" class="form-control"
                                    value="{{ $variant->warranty_discription }}">{{ $variant->warranty_discription }}
                                </textarea>
                            </div>


                            <div class="col-md-8 mt-2">
                                <label>Image</label>


                                <div class="input-group">
                                    <span class="input-group-btn">
                                        <a id="variants{{ $index }}image" data-input="variants{{ $index }}images"
                                            data-preview="variants{{ $index }}image_preview" class="btn btn-primary text-white">
                                            <i class="fa fa-picture-o"></i> Choose
                                        </a>
                                    </span>
                                    <input id="variants{{ $index }}images" class="form-control" type="text" name="variants[{{ $index }}][image]" value="{{ $variant->image }}">
                                </div>
                                <div id="variants{{ $index }}image_preview" style="margin-top:15px;max-height:100px;"></div>
                            </div>

                    </div>
                </div>
                <script>
                    $('#variants{{ $index }}image').filemanager('image',"{{env('APP_URL') }}");
                </script>
                @endforeach

            </div>
           <div class="d-flex gap-2 mt-3">
                <button type="button" class="btn btn-sm btn-primary" id="add-variant-btn">
                    Add Spare
                </button>
                <button type="button" class="btn btn-sm btn-danger" id="remove-variant-btn" disabled>
                    Remove Spare
                </button>
            </div>

            <template id="variant-template">
                <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
                <script src="{{ asset('vendor/laravel-filemanager/js/lfm.js') }}"></script>
                <script src="{{ asset('vendor/laravel-filemanager/js/stand-alone-button.js') }}"></script>
                <div class="card p-3 mt-3 variant-item border rounded" data-index="__INDEX__">
                    <h5>Spare Option <span class="variant-number">__INDEX__</span></h5>
                    <div class="row">
                        <div class="col-md-4">
                            <label>Title</label>
                            <input type="text" name="variants[__INDEX__][name]" class="form-control" value="__NAME__" />
                        </div>
                        <div class="col-md-4">
                            <label>{{ __('cms.products.price') }}</label>
                            <input type="text" step="0.01" name="variants[__INDEX__][price]" class="form-control"
                                value="__PRICE__" />
                        </div>
                        <div class="col-md-4 mt-2">
                            <label>Sequence</label>
                            <input type="number" name="variants[__INDEX__][sequence]" class="form-control"
                                value="__STOCK__" />

                        </div>
                        <div class="col-md-4 mt-2">
                            <label>Description</label>
                            <textarea type="text" name="variants[__INDEX__][description]" class="form-control"
                                value="__STOCK__"></textarea>
                        </div>
                        <div class="col-md-4 mt-2">
                            <label>Discount</label>
                            <input type="number" name="variants[__INDEX__][discount]" class="form-control" value="__STOCK__" />

                        </div>
                        <div class="col-md-4 mt-2">
                            <label>Regular Price</label>
                            <input type="text" name="variants[__INDEX__][regular_price]" class="form-control" value="__STOCK__" />

                        </div>
                        <div class="col-md-4 mt-2">
                            <label>Warranty</label>
                            <input type="text" name="variants[__INDEX__][warranty]" class="form-control" value="__STOCK__" />

                        </div>
                        <div class="col-md-4 mt-2">
                            <label>Warranty Discription</label>
                            <textarea type="text" name="variants[__INDEX__][warranty_discription]" class="form-control"
                                value="__STOCK__"></textarea>
                        </div>


                        <div class="col-md-8 mt-2">
                            <label>Image</label>


                            <div class="input-group">
                                <span class="input-group-btn">
                                    <a id="variants__INDEX__image" data-input="variants__INDEX__images"
                                        data-preview="variants__INDEX__image_preview"
                                        class="btn btn-primary text-white">
                                        <i class="fa fa-picture-o"></i> Choose
                                    </a>
                                </span>
                                <input id="variants__INDEX__images" class="form-control" type="text"
                                    name="variants[__INDEX__][image]">
                            </div>
                            <div id="variants__INDEX__image_preview" style="margin-top:15px;max-height:100px;"></div>
                        </div>





                    </div>
                </div>
                <script>
                    $('#variants__INDEX__image').filemanager('image',"{{env('APP_URL') }}");
                </script>
            </template>



            {{-- Submit --}}
            <div class="mt-4 text-start">
                <button type="submit" class="btn btn-primary">{{ __('cms.products.save_product') }}</button>
            </div>
        </form>
    </div>
</div>
<script>
    $('#lfm').filemanager('image',"{{env('APP_URL') }}");
</script>
@endsection

@section('js')

<script>
    let variantIndex = {{ count($product->variants) }};

    $('#add-variant-btn').click(function () {
        const template = $('#variant-template').html().replaceAll('__INDEX__', variantIndex);
        $('#Spare-wrapper').append(template);
        variantIndex++;
    });
    $('#remove-variant-btn').click(function () {
        const $variants = $('#variants-wrapper .variant-item');
        if ($variants.length > 0) {
        $variants.last().remove();
        variantIndex--;
        updateRemoveButtonState();
        }
    });

    function updateRemoveButtonState() {
        const count = $('#variants-wrapper .variant-item').length;
        $('#remove-variant-btn').prop('disabled', count === 0);
    }
</script>
{{-- Variant Template --}}
<script type="text/template" id="variant-template">
    <div class="variant-item mt-4" id="variant_new___INDEX__">
        <h5>
            {{ __('cms.products.variants') }} __INDEX__
            <button type="button" class="btn btn-danger btn-sm float-end" onclick="this.closest('.variant-item').remove();">
                {{ __('cms.products.remove') }}
            </button>
        </h5>
        <div class="row">
            <div class="col-md-4">
                <label>{{ __('cms.products.variant_name_en') }}</label>
                <input type="text" name="Spare[__INDEX__][name]" class="form-control" placeholder="Variant Name (EN)">
            </div>
            <div class="col-md-4">
                <label>{{ __('cms.products.price') }}</label>
                <input type="text" step="0.01" name="Spare[__INDEX__][price]" class="form-control">
            </div>
            <div class="col-md-4">
                <label>{{ __('cms.products.discount_price') }}</label>
                <input type="number" step="0.01" name="Spare[__INDEX__][discount_price]" class="form-control">
            </div>
            <div class="col-md-4 mt-2">
                <label>{{ __('cms.products.stock') }}</label>
                <input type="number" name="Spare[__INDEX__][stock]" class="form-control">
            </div>
            <div class="col-md-4 mt-2">
                <label>{{ __('cms.products.sku') }}</label>
                <input type="text" name="Spare[__INDEX__][SKU]" class="form-control">
            </div>
            <div class="col-md-4 mt-2">
                <label>{{ __('cms.products.barcode') }}</label>
                <input type="text" name="Spare[__INDEX__][barcode]" class="form-control">
            </div>
            <div class="col-md-4 mt-2">
                <label>{{ __('cms.products.weight') }}</label>
                <input type="text" name="Spare[__INDEX__][weight]" class="form-control" placeholder="e.g., 1.2 kg">
            </div>
            <div class="col-md-4 mt-2">
                <label>{{ __('cms.products.dimension') }}</label>
                <input type="text" name="Spare[__INDEX__][dimension]" class="form-control" placeholder="e.g., 10x20x5">
            </div>

        </div>
    </div>
</script>

<script>
    let selectedFiles = [];

    function previewMultipleImages(input) {
        const files = Array.from(input.files);

        files.forEach(file => {
            if (!selectedFiles.some(f => f.name === file.name && f.size === file.size)) {
                selectedFiles.push(file);
            }
        });

        const previewContainer = document.getElementById('productImagesPreview');
        previewContainer.innerHTML = '';

        selectedFiles.forEach(file => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.createElement('img');
                img.src = e.target.result;
                img.className = 'img-thumbnail m-1';
                img.style.maxWidth = '150px';
                previewContainer.appendChild(img);
            };
            reader.readAsDataURL(file);
        });

        const dataTransfer = new DataTransfer();
        selectedFiles.forEach(file => dataTransfer.items.add(file));
        input.files = dataTransfer.files;
    }

    function removeExistingImage(imageId) {
        const imageDiv = document.getElementById('image_' + imageId);
        if (imageDiv) {
            imageDiv.remove();
        }

        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'remove_images[]';
        input.value = imageId;
        document.getElementById('removedImagesInputs').appendChild(input);
    }

    function removeVariant(variantId) {
        const variantDiv = document.getElementById('variant_' + variantId);
        if (variantDiv) {
            variantDiv.remove();
        }

        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'remove_Spare[]';
        input.value = variantId;
        document.querySelector('form').appendChild(input);
    }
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


{{-- <script>
    let variantIndex = 0;

    function updateRemoveButtonState() {
        const count = $('#variants-wrapper .variant-item').length;
        $('#remove-variant-btn').prop('disabled', count === 0);
    }

    function addVariant(variant = {}) {
        let template = $('#variant-template').html();
        template = template
            .replace(/__INDEX__/g, variantIndex)
            .replace(/__NAME__/g, variant.name || '')
            .replace(/__PRICE__/g, variant.price || '')
            .replace(/__DISCOUNT__/g, variant.discount_price || '')
            .replace(/__STOCK__/g, variant.stock || '')
            .replace(/__SKU__/g, variant.SKU || '')
            .replace(/__BARCODE__/g, variant.barcode || '')
            .replace(/__WEIGHT__/g, variant.weight || '')
            .replace(/__DIMENSION__/g, variant.dimension || '')
            .replace(/__SIZE_SELECTED__/g, '')
            .replace(/__COLOR_SELECTED__/g, '');

        const $variant = $(template);

        if (variant.size_id) {
            $variant.find(`select[name="variants[${variantIndex}][size_id]"] option[value="${variant.size_id}"]`).attr('selected', 'selected');
        }
        if (variant.color_id) {
            $variant.find(`select[name="variants[${variantIndex}][color_id]"] option[value="${variant.color_id}"]`).attr('selected', 'selected');
        }

        $('#variants-wrapper').append($variant);
        variantIndex++;
        updateRemoveButtonState();
    }

    $('#add-variant-btn').click(function () {
        addVariant();
    });

    $('#remove-variant-btn').click(function () {
        const $variants = $('#variants-wrapper .variant-item');
        if ($variants.length > 0) {
            $variants.last().remove();
            variantIndex--;
            updateRemoveButtonState();
        }
    });

    $(document).ready(function () {
        @if(old('variants'))
            let oldVariants = @json(old('variants'));
            oldVariants.forEach(v => addVariant(v));
        @else
            addVariant();
        @endif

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
    });
</script>

{{-- Image Preview --}}
{{-- <script>
    let selectedFiles = []; --}}

{{-- // function previewMultipleImages(input) {
//     const files = Array.from(input.files);

//     files.forEach(file => {
//         const uniqueId = file.name + '_' + file.size;
//         if (!selectedFiles.some(f => f.uniqueId === uniqueId)) {
//             file.uniqueId = uniqueId;
//             selectedFiles.push(file);
//         }
//     });

//     const previewContainer = document.getElementById('productImagesPreview');
//     previewContainer.innerHTML = '';

//     selectedFiles.forEach(file => {
//         const reader = new FileReader();
//         reader.onload = function(e) {
//             const wrapper = document.createElement('div');
//             wrapper.className = 'position-relative m-1';

//             const img = document.createElement('img');
//             img.src = e.target.result;
//             img.className = 'img-thumbnail';
//             img.style.maxWidth = '150px';

//             const removeBtn = document.createElement('button');
//             removeBtn.type = 'button';
//             removeBtn.innerHTML = '&times;';
//             removeBtn.className = 'btn btn-sm btn-danger position-absolute top-0 end-0';
//             removeBtn.onclick = function() {
//                 selectedFiles = selectedFiles.filter(f => f.uniqueId !== file.uniqueId);
//                 updateFileInput(input);
//                 previewMultipleImages(input);
//             };

//             wrapper.appendChild(img);
//             wrapper.appendChild(removeBtn);
//             previewContainer.appendChild(wrapper);
//         };
//         reader.readAsDataURL(file);
//     });

//     updateFileInput(input);
// }

// function updateFileInput(input) {
//     const dataTransfer = new DataTransfer();
//     selectedFiles.forEach(file => dataTransfer.items.add(file));
//     input.files = dataTransfer.files;
// } --}}
{{-- </script> --}}

{{-- CKEditor --}}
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
