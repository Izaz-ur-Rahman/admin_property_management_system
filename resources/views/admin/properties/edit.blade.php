@extends('layouts.app')

@section('body')
<div class="container mt-4">

    <div class="bg-primary text-white p-3 rounded shadow-sm d-flex justify-content-between align-items-center">
        <h3 class="m-0">Edit Property</h3>
    </div>

    <div class="card shadow mt-3 border-0">
        <div class="card-body">

            <form method="post" action="{{ route('admin.properties.update', $property->id) }}" 
                  enctype="multipart/form-data" id="propertyEditForm">
                @csrf @method('PUT')

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Title *</label>
                        <input type="text" name="title" class="form-control form-control-lg" 
                               required value="{{ $property->title }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Location *</label>
                        <input type="text" name="location" class="form-control form-control-lg" 
                               required value="{{ $property->location }}">
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="fw-bold">Type *</label>
                        <select name="type" class="form-select form-select-lg" required>
                            @foreach(['pool','farmhouse','resort','airbnb','staycation'] as $t)
                                <option value="{{ $t }}" @if($property->type==$t) selected @endif>
                                    {{ ucfirst($t) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="fw-bold">Price *</label>
                        <input type="number" step="0.01" name="price" 
                               class="form-control form-control-lg" required 
                               value="{{ $property->price }}">
                    </div>

                    <div class="col-md-4">
                        <label class="fw-bold">Status</label>
                        <select name="status" class="form-select form-select-lg">
                            <option value="pending" @if($property->status=='pending') selected @endif>Pending</option>
                            <option value="approved" @if($property->status=='approved') selected @endif>Approved</option>
                            <option value="rejected" @if($property->status=='rejected') selected @endif>Rejected</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="fw-bold">Description</label>
                    <textarea name="description" class="form-control" rows="3">{{ $property->description }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="fw-bold">Features</label>
                    <div class="p-2 border rounded bg-light">
                        <div class="form-check">
                            <input type="checkbox" name="features[]" value="wifi" class="form-check-input" 
                                   id="ef_wifi" @if(in_array('wifi', $property->features ?? [])) checked @endif>
                            <label class="form-check-label" for="ef_wifi">WiFi</label>
                        </div>
                        <div class="form-check">
                            <input type="checkbox" name="features[]" value="pool" class="form-check-input" 
                                   id="ef_pool" @if(in_array('pool', $property->features ?? [])) checked @endif>
                            <label class="form-check-label" for="ef_pool">Pool</label>
                        </div>
                        <div class="form-check">
                            <input type="checkbox" name="features[]" value="parking" class="form-check-input" 
                                   id="ef_parking" @if(in_array('parking', $property->features ?? [])) checked @endif>
                            <label class="form-check-label" for="ef_parking">Parking</label>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="fw-bold">Existing Images</label>
                    <div class="d-flex flex-wrap gap-3">
                        @foreach($property->images ?? [] as $img)
                            <div class="position-relative text-center">
                                <img src="{{ asset('uploads/properties/'.$img) }}" 
                                     class="rounded border" style="max-width:120px; height:100px; object-fit:cover; display:block;">
                                <div class="form-check mt-1">
                                    <input type="checkbox" name="delete_images[]" value="{{ $img }}" 
                                           class="form-check-input" id="del_{{ $img }}">
                                    <label class="form-check-label" for="del_{{ $img }}">Delete</label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="mb-3">
                    <label class="fw-bold">Add Images</label>
                    <div id="imageInputs">
                        <div class="input-group mb-2">
                            <input type="file" name="images[]" accept="image/*" class="form-control image-file">
                            <button type="button" class="btn btn-outline-danger remove-file" onclick="removeFileInput(this)">Remove</button>
                        </div>
                    </div>
                    <button type="button" class="btn btn-secondary btn-sm" id="addImage">+ Add Another Image</button>

                    <div class="mt-3 d-flex flex-wrap gap-2" id="previewArea"></div>
                </div>

                <button class="btn btn-primary px-4 py-2">Update Property</button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('addImage').addEventListener('click', function(){
        const wrapper = document.createElement('div');
        wrapper.className = 'input-group mb-2';
        wrapper.innerHTML = `<input type="file" name="images[]" accept="image/*" class="form-control image-file">
                             <button type="button" class="btn btn-outline-danger remove-file" onclick="removeFileInput(this)">Remove</button>`;
        document.getElementById('imageInputs').appendChild(wrapper);
    });

    function removeFileInput(btn){ btn.closest('.input-group').remove(); }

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
                    img.className = "rounded border";
                    img.style.maxWidth = '130px';
                    img.style.height = '100px';
                    img.style.objectFit = 'cover';
                    previewArea.appendChild(img);
                }
                r.readAsDataURL(file);
            });
        }
    });
</script>
@endpush
