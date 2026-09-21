@extends('admin.layouts.admin')

@section('content')
<div class="card mt-4">
    <div class="card-header card-header-bg text-white">
            <h6 class="d-flex align-items-center mb-0 dt-heading">Edit Staff</h6>
        </div>
    <div class="card-body">
       <form action="{{ isset($vendors) ? route('admin.vendors.update', $vendors->id) : route('admin.vendors.store') }}" method="POST"
            enctype="multipart/form-data">
            @csrf
            @if(isset($vendors))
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
            <div class="mb-3">
                <label for="name" class="form-label">Select Store</label>

                <select name="store" class="form-control" required>
                    @foreach($stores as $store)
                    <option value="{{ $store->id }}" {{ $store->id == old('store', $vendors->store) ? 'selected' : ''
                        }}>{{ $store->title ?? '—' }}</option>
                    @endforeach
                </select>

            </div>

            <div class="mb-3">
                <label for="name" class="form-label">Staff Name</label>
                <input type="text" name="name" class="form-control" value="{{ $vendors->name ?? '' }}" required>
                @error('name') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Staff Email</label>
                <input type="email" name="email" class="form-control" value="{{ $vendors->email ?? ''}}" required>
                @error('email') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label for="phone" class="form-label">Phone</label>
                <input type="text" name="phone" class="form-control" value="{{ $vendors->phone ?? '' }}">
                @error('phone') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">{{ __('cms.vendors.password') }}</label>
                <input type="password" name="password" class="form-control"  >
                @error('password') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label for="password_confirmation" class="form-label">{{ __('cms.vendors.confirm_password') }}</label>
                <input type="password" name="password_confirmation" class="form-control" >
            </div>

            <div class="mb-3">
                <label for="status" class="form-label">{{ __('cms.vendors.status') }}</label>
                <select name="status" class="form-select" required>
                    <option value="active" {{ old('status',$vendors->status)=='active' ? 'selected' : '' }}>{{ __('cms.vendors.active') }}</option>
                    <option value="inactive" {{ old('status',$vendors->status)=='inactive' ? 'selected' : '' }}>{{ __('cms.vendors.inactive') }}</option>
                    <option value="banned" {{ old('status',$vendors->status)=='banned' ? 'selected' : '' }}>{{ __('cms.vendors.banned') }}</option>
                </select>
                @error('status') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <button type="submit" class="btn btn-success">Update Staff</button>
            <a href="{{ route('admin.vendors.index') }}" class="btn btn-secondary">{{ __('cms.vendors.cancel') }}</a>
        </form>
    </div>
</div>
@endsection
