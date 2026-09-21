@extends('admin.layouts.admin')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="{{ asset('vendor/laravel-filemanager/js/lfm.js') }}"></script>
<script src="{{ asset('vendor/laravel-filemanager/js/stand-alone-button.js') }}"></script>
@section('content')

<div class="card mt-4">
    <div class="card-header card-header-bg text-white">
        <h6 class="d-flex align-items-center mb-0 dt-heading">View Order</h6>
    </div>
    <div class="card-body">
        <form action="{{ isset($order) ? route('admin.orders.update', $order->id) : route('admin.orders.store') }}"
            method="POST" enctype="multipart/form-data">
            @csrf
            @if(isset($order))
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
                <div class="col-md-6"><label class="form-label">Customer Name</label>

                <input class="form-control" type="text" value="{{$order->name}}"></div>
                <div class="col-md-6"><label class="form-label">Store Name</label>
                    <input class="form-control" type="text" value="{{$order->storename}}">
                </div>
                <div class="col-md-6"><label class="form-label">Pick up Address</label>({{$order->pickup_type ?? 'Home'}})
                    <textarea class="form-control" type="text" value="{{$order->pickup_address}}">{{$order->pickup_address}}</textarea>
                    <a href="https://www.google.com/maps/search/?api=1&query={{$order->pickup_map}}" target="_blank">Show on Google
                        Maps</a>
                </div>
                <div class="col-md-6"><label class="form-label">Door Step Delivery</label>({{$order->doorstep_type ?? 'Home'}})
                    <textarea class="form-control" type="text" value="{{$order->door_location_address}}">{{$order->door_location_address}}</textarea>
                    <a href="https://www.google.com/maps/search/?api=1&query={{$order->door_location_map}}" target="_blank">Show on Google
                        Maps</a>
                </div>



                <div class="col-md-6"><label class="form-label">Delivery Address </label>({{$order->delivery_type ?? 'Home'}} )
                    <textarea class="form-control" type="text" value="{{$order->delivery_address}}">{{$order->delivery_address}}</textarea>
                    <a href="https://www.google.com/maps/search/?api=1&query={{$order->delivery_map}}" target="_blank">Show on Google
                        Maps</a>
                </div>

                <div class="col-md-6"><label class="form-label">Preferred Pickup Date </label>
                    <input class="form-control" type="date" name="pickup_date" value="{{$order->pickup_date}}">
                </div>
                <div class="col-md-6"><label class="form-label">Preferred Time Slot </label>
                    <select name="pickup_time" class="form-control">
                        <option value="" {{ empty($order->pickup_time) ? 'selected' : '' }}>None</option>
                        <option value="9 AM - 12 PM" {{ $order->pickup_time == '9 AM - 12 PM' ? 'selected' : '' }}>9 AM - 12 PM</option>
                        <option value="12 PM - 3 PM" {{ $order->pickup_time == '12 PM - 3 PM' ? 'selected' : '' }}>12 PM - 3 PM</option>
                        <option value="3 PM - 6 PM" {{ $order->pickup_time == '3 PM - 6 PM' ? 'selected' : '' }}>3 PM - 6 PM</option>
                        <option value="6 PM - 9 PM" {{ $order->pickup_time == '6 PM - 9 PM' ? 'selected' : '' }}>6 PM - 9 PM</option>
                    </select>
                </div>

                <div class="col-md-6"><label class="form-label">Service Type </label>
                    <input class="form-control" type="text" value="{{$order->service_type}}">
                </div>
                <div class="col-md-3"><label class="form-label">Payment Method </label>
                    <input class="form-control" type="text" value="{{$order->payment_method}}">
                </div>

                <div class="col-md-3">
                    <input class="form-control" type="hidden" value="{{$product->id}}" id="product_id" name="product_id">

                    <label class="form-label">{{ __('cms.products.category') }}</label>

                    <select id="category_id" name="category_id" class="form-control" @readonly(true)>
                        <option>Select</option>
                        @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ $category->id == old('category_id', $product->category_id) ? 'selected' : ''
                            }}>{{ $category->translation->name ?? '—' }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ __('cms.products.brand') }}</label>
                    <select id='brand_id' name="brand_id" class="form-control">
                        <option value="">Select</option>

                        @foreach($brands as $brand)
                        <option value="{{ $brand->id }}" {{ $brand->id == old('brand_id', $product->brand_id) ? 'selected' : ''
                            }}>{{ $brand->slug ?? '—' }}</option>
                        @endforeach


                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Product</label>
                    <select id='model_id' name="model_id" class="form-control">
                        <option value="">Select</option>
                        @foreach($models as $model)
                        <option value="{{ $model->id }}" {{ $model->id == old('model_id', $product->model_id) ? 'selected' : ''
                                }}>{{ $model->slug ?? '—' }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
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
                <div class="col-md-8 mt-2">
                    <label>Image</label>
                    <input class="form-control mb-2" type="text" value="{{$order->images}}">
                    @if($order->images)
                        <img src="{{ $order->images }}" style="max-height:100px; width:auto; border-radius:8px; border:1px solid #ddd; padding:4px;" alt="Order Image" />
                    @endif
                    <div id="variants__INDEX__image_preview" style="margin-top:15px;max-height:100px;"></div>
                </div>

            </div>
            {{-- <div class="col-md-6">
                <label class="form-label">Sequence</label>
                <input type="number" name="sequence" class="form-control" value="{{ $product->sequence ?? '' }}" readonly />

            </div> --}}


            <div id="Spare-wrapper">
                @foreach ($variantID as $index => $variant)
            {{-- //@if (in_array($variant->id, $variantID)) --}}
                <div class="variant-item mt-4" id="variant_{{ $variant->id }}">
                    <h5>
                        Spare Option {{ $index + 1 }}
                        {{-- <button type="button" class="btn btn-danger btn-sm float-end" onclick="removeVariant({{ $variant->id }})">
                            {{ __('cms.products.remove') }}
                        </button> --}}
                    </h5>
                    <div class="row">
                        @php
                        $enTranslation = $variant->translations->firstWhere('language_code', 'en');
                        @endphp
                        <input type="hidden" name="variants[{{ $index }}][id]" class="form-control"
                            value="{{ $variant->id }}" />


                        <div class="col-md-3">
                            <label>Title</label>
                            <input type="text" name="variants[{{ $index }}][name]" class="form-control" value="{{ $enTranslation->name }}" />
                        </div>
                        <div class="col-md-1 mt-2">
                            <label>Sequence</label>
                            <input type="text" name="variants[{{ $index }}][sequence]" class="form-control"
                                value="{{ $variant->sequence }}" />

                        </div>
                        <div class="col-md-1 mt-2">
                            <label>Discount</label>
                            <input type="text" name="variants[{{ $index }}][discount_price]" class="form-control"
                                value="{{ $variant->discount_price }}" />

                        </div>
                        <div class="col-md-2 mt-2">
                            <label>Regular Price</label>
                            <input type="number" name="variants[{{ $index }}][regular_price]" class="form-control"
                                value="{{ $variant->regular_price }}" />

                        </div>
                        <div class="col-md-2">
                            <label>{{ __('cms.products.price') }}</label>
                            <input type="number" step="0.01" name="variants[{{ $index }}][productprice]" class="form-control" value="{{ $variant->price }}" />
                        </div>


                        <div class="col-md-3">
                            <label class="text-danger">Order Price</label>
                            <input type="text" step="0.01" name="variants[{{ $index }}][price]" class="form-control variant-price"
                                value="{{ $variant->order_price }}" />
                        </div>


                        <div class="col-md-4 mt-2">
                            <label>Description</label>
                            <textarea type="text" name="variants[{{ $index }}][description]" class="form-control" value="{{ $variant->description }}"></textarea>
                        </div>


                        <div class="col-md-4 mt-2">
                            <label>Warranty</label>
                            <input type="text" name="variants[{{ $index }}][warranty]" class="form-control"
                                value="{{ $variant->warranty }}" />

                        </div>
                        <div class="col-md-4 mt-2">
                            <label>Warranty Discription</label>

                                <textarea type="text" name="variants[{{ $index }}][warranty_discription]" class="form-control"
                                    value="{{ $variant->warranty_discription }}">{{ $variant->warranty_discription }}
                                                                </textarea>

                        </div>


                        <div class="col-md-8 mt-2">
                            <label>Image</label>
                            <input id="variants{{ $index }}images" class="form-control mb-2" type="text" name="variants[{{ $index }}][image]" value="{{ $variant->image }}">
                            @if($variant->image)
                                <img src="{{ $variant->image }}" style="max-height:100px; width:auto; border-radius:8px; border:1px solid #ddd; padding:4px;" alt="Variant Image" />
                            @endif
                            <div id="variants{{ $index }}image_preview" style="margin-top:15px;max-height:100px;"></div>
                        </div>

                    </div>
                </div>
                {{-- @endif --}}
                @endforeach

            </div>

            <div class="d-flex gap-2 mt-3">
                <button type="button" class="btn btn-sm btn-primary" id="add-variant-btn">
                    Add Spare
                </button>
                <button type="button" class="btn btn-sm btn-danger" id="remove-variant-btn" >
                    Remove Spare
                </button>
            </div>
            <div id="variants-wrapper" class="mt-3">
                <template id="variant-template">
                    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
                    <script src="{{ asset('vendor/laravel-filemanager/js/lfm.js') }}"></script>
                    <script src="{{ asset('vendor/laravel-filemanager/js/stand-alone-button.js') }}"></script>
                    <div class="card p-3 mt-3 variant-item border rounded" data-index="__INDEX__">
                        <h5>Spare Option <span class="variant-number">__INDEX__</span></h5>
                        <div class="row">
                            <div class="col-md-3">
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
                            <div class="col-md-4">
                                <label>Title</label>
                                <input type="text" name="variants[__INDEX__][name]" class="form-control" value="" />
                            </div>
                            <div class="col-md-4">
                                <label>{{ __('cms.products.price') }}</label>
                                <input type="text" step="0.01" name="variants[__INDEX__][price]" class="form-control"
                                    value="" />
                            </div>
                            <div class="col-md-4 mt-2">
                                <label>Sequence</label>
                                <input type="number" name="variants[__INDEX__][sequence]" class="form-control"
                                    value="" />

                            </div>
                            <div class="col-md-4 mt-2">
                                <label>Description</label>
                                <textarea type="text" name="variants[__INDEX__][description]" class="form-control"
                                    value=""></textarea>
                            </div>
                            <div class="col-md-4 mt-2">
                                <label>Discount</label>
                                <input type="number" name="variants[__INDEX__][discount]" class="form-control"
                                    value="" />

                            </div>
                            <div class="col-md-4 mt-2">
                                <label>Regular Price</label>
                                <input type="text" name="variants[__INDEX__][regular_price]" class="form-control"
                                    value="" />

                            </div>
                            <div class="col-md-4 mt-2">
                                <label>Warranty</label>
                                <input type="text" name="variants[__INDEX__][warranty]" class="form-control"
                                    value="" />

                            </div>
                            <div class="col-md-4 mt-2">
                                <label>Warranty Discription</label>
                                <textarea type="text" name="variants[__INDEX__][warranty_discription]" class="form-control"
                                    value=""></textarea>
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
            </div>
            <div class="row mt-4">

                <div class="col-md-3"><label class="form-label text-danger">Payment Status </label>
                    <select id="payment_status" name="payment_status" class="form-control">

                        <option value="Paid" {{ 'Paid'==old('payment_status', $order->payment_status) ? 'selected' : ''
                            }}>Paid</option>
                        <option value="Not Paid" {{ 'Not Paid'==old('payment_status', $order->payment_status) ? 'selected' : ''
                            }}>Not Paid</option>

                    </select>

                </div>
                <div class="col-md-3"><label class="form-label text-danger">Status</label>
                    <select id="orderStatus" name="orderStatus" class="form-control">
                        <option value="{{$order->status}}"> {{$order->status}}</option>
                        <option value="New Order"> New Order</option>
                        <option value="Accept">Accept</option>
                        <option value="Pick Up">Pick Up</option>
                        <option value="In Processing"> In Processing</option>
                        <option value="Completed">Completed</option>
                        <option value="Dispatch"> Dispatch</option>
                        <option value="Cancel">Cancel</option>
                    </select>
                </div>

                <div class="col-md-3"><label class="form-label text-danger">Additional Charge</label>
                    <input class="form-control" type="number" id="additional_charge"
                    name="additional_charge" value="{{$order->additional_charge}}">
                </div>

                <div class="col-md-3"><label class="form-label text-danger">Total Amount</label>
                    <input class="form-control" id="total_amount" name="total_amount" type="text" value="{{$order->total_amount}}">
                </div>
            </div>




            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const additionalInput = document.getElementById('additional_charge');
                    const totalInput = document.getElementById('total_amount');

                    // Function to calculate the total
                    function calculateTotal() {
                        let total = 0;

                        // 1. Sum up all variant prices
                        document.querySelectorAll('.variant-price').forEach(function(input) {
                            total += parseFloat(input.value) || 0;
                        });

                        // 2. Add the additional charge
                        let additional = parseFloat(additionalInput.value) || 0;
                        total += additional;

                        // 3. Update the total field
                        totalInput.value = total.toFixed(2);
                    }

                    // Attach listeners to all current and future price inputs
                    // Using event delegation for dynamic inputs
                    document.body.addEventListener('input', function (e) {
                        if (e.target.classList.contains('variant-price') || e.target.id === 'additional_charge') {
                            calculateTotal();
                        }
                    });

                    // Run once on load
                    calculateTotal();
                });
            </script>

<script>
    let variantIndex = {{ count($product->variants) }};

    $('#add-variant-btn').click(function () {
        const template = $('#variant-template').html().replaceAll('__INDEX__', variantIndex);
        $('#Spare-wrapper').append(template);
        variantIndex++;
    });
    $('#remove-variant-btn').click(function () { alert("herr");
        const $variants = $('#variants-wrapper .variant-item');
        if ($variants.length > 0) {
        $variants.last().remove();
        variantIndex--;
        updateRemoveButtonState();
        }
    });

    // function updateRemoveButtonState() {
    //     const count = $('#variants-wrapper .variant-item').length;
    //     $('#remove-variant-btn').prop('disabled', count === 0);
    // }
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
                <input type="text" step="0.01" name="Spare[__INDEX__][discount_price]" class="form-control">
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

{{-- Submit --}}
<div class="mt-4 text-start">
    <button type="submit" class="btn btn-primary">Update Status</button>
</div>
</form>
</div>
</div>
<script>
    $('#lfm').filemanager('image', "{{env('APP_URL') }}");
</script>
@endsection

@section('js')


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
