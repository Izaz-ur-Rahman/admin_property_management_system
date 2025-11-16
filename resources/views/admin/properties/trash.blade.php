@extends('layouts.app')

@section('body')
<div class="container mt-4">

    <div class="bg-primary text-white p-3 rounded shadow-sm mb-3">
        <h3 class="m-0">Trash</h3>
    </div>

    @if(session('success')) 
        <div class="alert alert-success">{{ session('success') }}</div> 
    @endif

    <div class="card shadow border-0">
        <div class="card-body">
            <table class="table table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Title</th>
                        <th>Type</th>
                        <th>Deleted At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($trashed as $t)
                    <tr>
                        <td>{{ $t->title }}</td>
                        <td>{{ ucfirst($t->type) }}</td>
                        <td>{{ $t->deleted_at->format('Y-m-d H:i') }}</td>
                        <td class="d-flex gap-2">
                            <form method="post" action="{{ route('admin.properties.restore', $t->id) }}">
                                @csrf
                                <button class="btn btn-sm btn-success">Restore</button>
                            </form>
                            <form method="post" action="{{ route('admin.properties.forceDelete', $t->id) }}" 
                                  onsubmit="return confirm('Permanently delete?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger">Delete Permanently</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted">No trashed properties found</td>
                    </tr>
                @endforelse
                </tbody>
            </table>

            <div class="mt-3">
                {{ $trashed->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
