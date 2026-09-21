@extends('admin.layouts.admin')

@section('css')
<style>
    body {
        background-color: #ffffff;
        color: #333333;
    }

    .login-container {
        max-width: 400px;
        margin: 50px auto;
        background-color: #ffffff;
        padding: 30px;
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .form-control:focus {
        border-color: #66b3ff;
        box-shadow: 0 0 0 0.2rem rgba(102, 179, 255, 0.25);
    }

    .btn-primary {
        background-color: #66b3ff;
        border-color: #66b3ff;
    }

    .btn-primary:hover {
        background-color: #559fdc;
        border-color: #559fdc;
    }

    .dashboard-item {
        display: flex;
        align-items: center;
        padding: 10px 15px;
        border-radius: 10px;
        cursor: pointer;
        transition: background 0.3s;
        border: 1px solid #b0b0b0;
    }

    .dashboard-item:hover {
        background: #f8f9fa;
    }

    .icon-container {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: #e0e0e0;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
        border: 1px solid #b0b0b0;
    }

    .icon-container i {
        font-size: 20px;
        color: #555;
    }

    .text-container {
        flex-grow: 1;
    }

    .text-container h6 {
        margin: 0;
        font-size: 16px;
        font-weight: 600;
        color: #2d2d2d;
    }

    .text-container p {
        margin: 0;
        font-size: 14px;
        color: #6c757d;
    }

    .arrow {
        color: #555;
        font-size: 16px;
    }
</style>
@endsection

@section('content')
<div class="container mt-4">
    <div class="input-group" style="width: 50%;margin-bottom: 2%;">
        <label class="form-label">Folder Name : </label>
         {{-- <input type="text" name="folderName" class="form-control " id="folderName" style="margin-left: 2%;"> --}}
        {{-- <select id="type" name="type" class="form-control" style="margin-left: 2%;">
            <option>Select</option> --}}

        {{-- </select>
        <button type="button" class="btn btn-info"><a
                class="nav-link {{ Route::currentRouteName() == 'admin.galleryExport' ? 'active' : '' }}"
                href="{{ route('admin.galleryExport') }}">Export</a></button> --}}

                <input type="text" name="folderName" class="form-control" id="folderName">

                <button type="button" class="btn btn-info" onclick="exportFolder()">
                    Export
                </button>
    </div>




    <script>
        function exportFolder() {
        // 1. Get the value from the input
        let folder = document.getElementById('folderName').value;

        if(!folder) {
            alert("Please enter a folder name");
            return;
        }

        // 2. Redirect to the route with the folder as a parameter
        // This generates: /admin/gallery-export?folderName=your_value
        window.location.href = "{{ route('admin.galleryExport') }}?folderName=" + encodeURIComponent(folder);
    }
    </script>

    <div class="row g-3">
        <iframe src="{{ route('unisharp.lfm.show', ['type' => 'file']) }}" title="FileManager" style="width: 100%; height: 600px; border: none;"></iframe>
    </div>
</div>
@endsection
