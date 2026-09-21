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
    {{-- <div class="row g-3">
        <div class="col-md-3">
            <div class="dashboard-item">
                <div class="icon-container">
                    <i class="fas fa-dollar-sign"></i>
                </div>
                <div class="text-container">
                    <h6>Total Sales</h6>
                    <p>Today: Rs. {{$data['amount']}}</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="dashboard-item">
                <div class="icon-container">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <div class="text-container">
                    <h6>Total Orders</h6>
                    <p>Completed: {{$data['totalOrder']}}</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="dashboard-item">
                <div class="icon-container">
                    <i class="fas fa-store"></i>
                </div>
                <div class="text-container">
                    <h6>Total Store</h6>
                    <p>Active: {{$data['totalStore']}}</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="dashboard-item">
                <div class="icon-container">
                    <i class="fas fa-users"></i>
                </div>
                <div class="text-container">
                    <h6>Total Customers</h6>
                    <p>Completed: {{$data['totalCustomer']}}</p>
                </div>
            </div>
        </div>
    </div> --}}
    <iframe
        src="https://calendar.google.com/calendar/embed?title=Put%20your%20Title%20here&amp;showCalendars=0&amp;height=600&amp;wkst=1&amp;bgcolor=%23ffffff&amp;src=8d3fc8l9g04n7r9im45fsn08ak%40group.calendar.google.com&amp;color=%238D6F47&amp;ctz=America%2FNew_York"
        style="border-width:0" width="1000" height="600" frameborder="0" scrolling="no"></iframe>
</div>
@endsection

@section('js')
<script>
    // Automatically refresh the dashboard every 60 seconds
    setInterval(function() {
        window.location.reload();
    }, 60000);
</script>
@endsection

