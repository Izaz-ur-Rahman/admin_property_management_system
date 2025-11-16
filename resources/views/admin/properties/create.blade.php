@extends('layouts.app')

@section('body')
<div class="container mt-4">
    <h3>Add Property</h3>
    <form method="post" action="{{ route('admin.properties.store') }}" enctype="multipart/form-data" id="propertyForm">
        @csrf
        <div class="mb-3">
            <label>Title *</label>
            <input type="text" name="title" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Location *</label>
            <input type="text" name="location" class="form-control" required>
        </div>
        <div class="mb-3 row">
            <div class="col-md-4">
                <label>Type *</label>
                <select name="type" class="form-select" required>
                    <option value="">Select Type</option>
                    @foreach(['pool','farmhouse','resort','airbnb','staycation'] as $t)
                    <option value="{{ $t }}">{{ ucfirst($t) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label>Price *</label>
                <input type="number" step="0.01" name="price" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label>Status</label>
                <select name="status" class="form-select">
                    <option value="pending">Pending</option>
                    <option value="approved">Approved</option>
                    <option value="rejected">Rejected</option>
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control"></textarea>
        </div>

        <div class="mb-3">
            <label>Features</label>
            <div class="form-check">
                <input type="checkbox" name="features[]" value="wifi" class="form-check-input" id="f_wifi"><label for="f_wifi" class="form-check-label">WiFi</label>
            </div>
            <div class="form-check">
                <input type="checkbox" name="features[]" value="pool" class="form-check-input" id="f_pool"><label for="f_pool" class="form-check-label">Pool</label>
            </div>
            <div class="form-check">
                <input type="checkbox" name="features[]" value="parking" class="form-check-input" id="f_parking"><label for="f_parking" class="form-check-label">Parking</label>
            </div>
        </div>

        <div class="mb-3">
            <label>Images</label>
            <div id="imageInputs">
                <div class="input-group mb-2">
                    <input type="file" name="images[]" accept="image/*" class="form-control image-file">
                    <button type="button" class="btn btn-outline-danger remove-file" onclick="removeFileInput(this)">Remove</button>
                </div>
            </div>
            <button type="button" class="btn btn-sm btn-secondary" id="addImage">Add Another Image</button>

            <div class="mt-3" id="previewArea"></div>
        </div>

        <button class="btn btn-primary">Save</button>
    </form>
</div>
@endsection

@push('scripts')
<script>
    // Add/Remove file inputs dynamically
    document.getElementById('addImage').addEventListener('click', function(){
        const wrapper = document.createElement('div');
        wrapper.className = 'input-group mb-2';
        wrapper.innerHTML = `<input type="file" name="images[]" accept="image/*" class="form-control image-file"><button type="button" class="btn btn-outline-danger remove-file" onclick="removeFileInput(this)">Remove</button>`;
        document.getElementById('imageInputs').appendChild(wrapper);
    });

    function removeFileInput(btn){
        btn.closest('.input-group').remove();
    }

    // Preview images before upload
    document.addEventListener('change', function(e){
        if (e.target.matches('.image-file')) {
            const files = [];
            document.querySelectorAll('.image-file').forEach(input=>{
                if (input.files && input.files[0]) files.push(input.files[0]);
            });
            const previewArea = document.getElementById('previewArea');
            previewArea.innerHTML = '';
            files.forEach(file=>{
                const r = new FileReader();
                r.onload = function(evt){
                    const img = document.createElement('img');
                    img.src = evt.target.result;
                    img.style.maxWidth = '150px';
                    img.style.marginRight = '8px';
                    img.style.marginBottom = '8px';
                    previewArea.appendChild(img);
                }
                r.readAsDataURL(file);
            });
        }
    });

    // Basic client-side validation
    document.getElementById('propertyForm').addEventListener('submit', function(e){
        const title = this.querySelector('input[name="title"]').value.trim();
        if (!title) {
            e.preventDefault();
            alert('Title is required');
        }
    });
</script>
@endpush
