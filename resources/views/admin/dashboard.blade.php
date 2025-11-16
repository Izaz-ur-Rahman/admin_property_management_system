@extends('layouts.app')

@section('body')
<style>
    body {
        background: #0a1c3f;
        font-family: 'Segoe UI', sans-serif;
        color: #fff;
    }

    h2, h4, h5 {
        color: #e8efff;
    }

    .card {
        background: linear-gradient(135deg, #0f2d65, #163b8a);
        border: 1px solid rgba(255,255,255,0.1);
        border-radius: 14px;
        box-shadow: 0 6px 25px rgba(0,0,0,0.35);
        color: #fff;
        transition: 0.3s;
    }
    .card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 30px rgba(0,0,0,0.45);
    }

    .stat-number {
        font-size: 2.2rem;
        font-weight: 700;
        margin-top: -6px;
    }

    .btn-logout {
        border-radius: 10px;
        border: 1px solid #9cbaff;
        color: #dce6ff;
        padding: 8px 18px;
        transition: 0.3s;
    }
    .btn-logout:hover {
        background: #1e3f8c;
        border-color: #bfd2ff;
        color: #fff;
    }

    .action-card {
        text-align: center;
        cursor: pointer;
        transition: 0.3s;
    }
    .action-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(0,0,0,0.4);
    }

    .table {
        background: rgba(255,255,255,0.06);
        border-radius: 12px;
        overflow: hidden;
        color: #fff;
    }
    .table th {
        background: rgba(255,255,255,0.15);
        color: #dce6ff;
        font-weight: 600;
        border: none;
    }
    .table td {
        background: rgba(255,255,255,0.04);
        border: none;
        color: #eaf1ff;
    }
    .table tr:hover td {
        background: rgba(255,255,255,0.09);
    }

</style>

<div class="container mt-4">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Admin Dashboard</h2>
        <form method="post" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-logout">Logout</button>
        </form>
    </div>

    <!-- Quick Action Buttons -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <a href="{{ route('admin.properties.create') }}" class="card p-3 action-card text-decoration-none text-white">
                <h5>Add Property</h5>
                <i class="bi bi-plus-circle fs-1"></i>
            </a>
        </div>
        <div class="col-md-3 mb-3">
            <a href="{{ route('admin.properties.index') }}" class="card p-3 action-card text-decoration-none text-white">
                <h5>Manage Properties</h5>
                <i class="bi bi-list-ul fs-1"></i>
            </a>
        </div>
        <div class="col-md-3 mb-3">
            <a href="{{ route('admin.properties.trash') }}" class="card p-3 action-card text-decoration-none text-white">
                <h5>Trash</h5>
                <i class="bi bi-trash fs-1"></i>
            </a>
        </div>
        <div class="col-md-3 mb-3">
            <a href="{{ route('admin.dashboard') }}" class="card p-3 action-card text-decoration-none text-white">
                <h5>Refresh Dashboard</h5>
                <i class="bi bi-arrow-clockwise fs-1"></i>
            </a>
        </div>
    </div>

    <!-- Stats Boxes -->
    <div class="row">
        <div class="col-md-3 mb-3">
            <div class="card p-3 text-center">
                <h5>Total Properties</h5>
                <div class="stat-number">{{ \App\Models\Property::count() }}</div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card p-3 text-center">
                <h5>Approved</h5>
                <div class="stat-number">{{ \App\Models\Property::where('status','approved')->count() }}</div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card p-3 text-center">
                <h5>Pending</h5>
                <div class="stat-number">{{ \App\Models\Property::where('status','pending')->count() }}</div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card p-3 text-center">
                <h5>Rejected</h5>
                <div class="stat-number">{{ \App\Models\Property::where('status','rejected')->count() }}</div>
            </div>
        </div>
    </div>

    <!-- Recent Properties -->
    <div class="mt-5">
        <h4>Recent 5 Properties</h4>

        <table class="table table-hover mt-3">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Type</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>Created</th>
                </tr>
            </thead>
            <tbody>
                @foreach(\App\Models\Property::latest()->take(5)->get() as $p)
                <tr>
                    <td>{{ $p->title }}</td>
                    <td>{{ ucfirst($p->type) }}</td>
                    <td>{{ $p->price }}</td>
                    <td>{{ ucfirst($p->status) }}</td>
                    <td>{{ $p->created_at->format('Y-m-d') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>
@endsection
