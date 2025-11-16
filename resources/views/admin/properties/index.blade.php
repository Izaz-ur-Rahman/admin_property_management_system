@extends('layouts.app')

@section('body')
<style>
    body {
        background: #0a1c3f;
        font-family: 'Segoe UI', sans-serif;
        color: #fff;
    }

    h3 {
        color: #e8efff;
        font-weight: 600;
    }

    .btn-primary {
        background: #1e40af;
        border: none;
        font-weight: 600;
        padding: 8px 18px;
        border-radius: 10px;
    }
    .btn-primary:hover {
        background: #293fc4;
    }

    .btn-secondary {
        background: #475569;
        border: none;
        font-weight: 600;
        padding: 8px 18px;
        border-radius: 10px;
    }
    .btn-secondary:hover {
        background: #64748b;
    }

    .filter-box {
        background: rgba(255,255,255,0.08);
        padding: 18px;
        border-radius: 14px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.3);
        border: 1px solid rgba(255,255,255,0.1);
    }

    .form-control, .form-select {
        background: rgba(255,255,255,0.15);
        border: none;
        color: #e6eeff;
        height: 45px;
    }
    .form-control::placeholder {
        color: #c9d6ff;
    }
    .form-select option {
    background: #fff; /* dark dropdown background */
    color: darkblue;      /* light text */
}
    .form-control:focus, .form-select:focus {
        background: rgba(255,255,255,0.22);
        color: #fff;
        box-shadow: none;
    }

    /* Table Styling */
    .table {
        border-radius: 12px;
        overflow: hidden;
        color: #fff;
        background: rgba(255,255,255,0.05);
    }
    .table th {
        background: rgba(255,255,255,0.14);
        color: #dce6ff;
        font-weight: 600;
        border: none !important;
    }
    .table td {
        background: rgba(255,255,255,0.06);
        border: none !important;
        color: #f0f4ff;
    }
    .table tr:hover td {
        background: rgba(255,255,255,0.12);
    }

    .btn-info {
        background: #0ea5e9;
        border: none;
        font-weight: 600;
        padding: 5px 12px;
    }
    .btn-info:hover {
        background: #0284c7;
    }

    .btn-danger {
        padding: 5px 12px;
        border-radius: 8px;
    }
</style>


<div class="container mt-4">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Manage Properties</h3>

        <div>
            <a href="{{ route('admin.properties.create') }}" class="btn btn-primary">➕ Add Property</a>
            <a href="{{ route('admin.properties.trash') }}" class="btn btn-secondary">🗑 Trash</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Filters Box -->
    <div class="filter-box mb-4">
        <form method="get" class="row g-3">

            <div class="col-md-3">
                <input name="search" value="{{ request('search') }}" 
                       class="form-control" placeholder="Search title or location">
            </div>

            <div class="col-md-2">
                <select name="type" class="form-select">
                    <option value="">All Types</option>
                    @foreach(['pool','farmhouse','resort','airbnb','staycation'] as $t)
                        <option value="{{ $t }}" @if(request('type')==$t) selected @endif>
                            {{ ucfirst($t) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    <option value="pending" @if(request('status')=='pending') selected @endif>Pending</option>
                    <option value="approved" @if(request('status')=='approved') selected @endif>Approved</option>
                    <option value="rejected" @if(request('status')=='rejected') selected @endif>Rejected</option>
                </select>
            </div>

            <div class="col-md-2">
                <select name="sort_by" class="form-select">
                    <option value="">Sort By</option>
                    <option value="price" @if(request('sort_by')=='price') selected @endif>Price</option>
                    <option value="created_at" @if(request('sort_by')=='created_at') selected @endif>Date</option>
                </select>
            </div>

            <div class="col-md-1">
                <select name="sort_dir" class="form-select">
                    <option value="desc" @if(request('sort_dir')=='desc') selected @endif>Desc</option>
                    <option value="asc" @if(request('sort_dir')=='asc') selected @endif>Asc</option>
                </select>
            </div>

            <div class="col-md-2">
                <button class="btn btn-secondary w-100">Apply</button>
            </div>
        </form>
    </div>

    <!-- Properties Table -->
    <table class="table table-hover" id="propertiesTable">
        <thead>
            <tr>
                <th>Title</th>
                <th>Type</th>
                <th>Price</th>
                <th>Status</th>
                <th>Created</th>
                <th style="width:150px;">Actions</th>
            </tr>
        </thead>

        <tbody>
        @forelse($properties as $p)
            <tr data-title="{{ $p->title }}" data-location="{{ $p->location }}">
                <td>{{ $p->title }}</td>
                <td>{{ $p->type }}</td>
                <td>{{ $p->price }}</td>
                <td>{{ $p->status }}</td>
                <td>{{ $p->created_at->format('Y-m-d') }}</td>

                <td>
                    <a href="{{ route('admin.properties.edit',$p->id) }}" class="btn btn-sm btn-info">Edit</a>

                    <form method="post" 
                          action="{{ route('admin.properties.destroy',$p->id) }}" 
                          style="display:inline-block"
                          onsubmit="return confirm('Move to trash?')">

                        @csrf 
                        @method('DELETE')

                        <button class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center py-3">No properties found</td>
            </tr>
        @endforelse
        </tbody>
    </table>

    <!-- Pagination -->
    <div class="mt-3">
        {{ $properties->links() }}
    </div>

</div>
@endsection
