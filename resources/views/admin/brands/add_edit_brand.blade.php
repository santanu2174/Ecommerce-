@extends('admin.layout.layout')
@section('content')
<main class="app-main">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            {{ isset($brand) ? 'Edit Brand' : 'Add Brand' }}
                        </h3>
                    </div>
                    <div class="card-body">
                        @if(session('error_message'))
                            <div class="alert alert-danger">{{ session('error_message') }}</div>
                        @endif
                        @if(session('success_message'))
                            <div class="alert alert-success">{{ session('success_message') }}</div>
                        @endif
                        <form method="POST" action="{{ isset($brand) ? route('brands.update', $brand->id) : route('brands.store') }}" enctype="multipart/form-data">
                            @csrf
                            @if(isset($brand))
                                @method('PUT')
                            @endif
                            <div class="mb-3">
                                <label for="name" class="form-label">Name</label>
                                <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $brand->name ?? '') }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="url" class="form-label">URL</label>
                                <input type="text" name="url" id="url" class="form-control" value="{{ old('url', $brand->url ?? '') }}" required>
                            </div>
                            
                                <div class="mb-3">
                                    <label for="image" class="form-label">Image</label>
                                    <div id="image-dropzone" class="dropzone"></div>
                                    @php
                                        $imageValue = old('image', isset($brand) && $brand->image && $brand->image !== 'undefined' ? $brand->image : '');
                                    @endphp
                                    <input type="hidden" name="image" id="image-hidden" value="{{ $imageValue }}">
                                </div>
                            
                                <div class="mb-3">
                                    <label for="logo" class="form-label">Logo</label>
                                    <div id="logo-dropzone" class="dropzone"></div>
                                    @php
                                        $logoValue = old('logo', isset($brand) && $brand->logo && $brand->logo !== 'undefined' ? $brand->logo : '');
                                    @endphp
                                    <input type="hidden" name="logo" id="logo-hidden" value="{{ $logoValue }}">
                                </div>
                            <div class="mb-3">
                                <label for="discount" class="form-label">Discount</label>
                                <input type="number" name="discount" id="discount" class="form-control" value="{{ old('discount', $brand->discount ?? 0) }}">
                            </div>
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea name="description" id="description" class="form-control">{{ old('description', $brand->description ?? '') }}</textarea>
                            </div>
                            <div class="mb-3">
                                <label for="meta_title" class="form-label">Meta Title</label>
                                <input type="text" name="meta_title" id="meta_title" class="form-control" value="{{ old('meta_title', $brand->meta_title ?? '') }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="meta_description" class="form-label">Meta Description</label>
                                <textarea name="meta_description" id="meta_description" class="form-control" required>{{ old('meta_description', $brand->meta_description ?? '') }}</textarea>
                            </div>
                            <div class="mb-3">
                                <label for="meta_keywords" class="form-label">Meta Keywords</label>
                                <input type="text" name="meta_keywords" id="meta_keywords" class="form-control" value="{{ old('meta_keywords', $brand->meta_keywords ?? '') }}">
                            </div>
                            <div class="mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select name="status" id="status" class="form-control">
                                    <option value="1" {{ old('status', $brand->status ?? 1) == 1 ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ old('status', $brand->status ?? 1) == 0 ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary">{{ isset($brand) ? 'Update' : 'Add' }} Brand</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function confirmDelete(button, type) {
    Swal.fire({
        title: 'Are you sure?',
        text: 'You will not be able to recover this ' + type + '!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            button.closest('form').submit();
        }
    });
}
</script>
@endpush
@push('scripts')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/min/dropzone.min.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/min/dropzone.min.js"></script>
<script>
Dropzone.autoDiscover = false;

const imageDropzone = new Dropzone("#image-dropzone", {
    url: "{{ route('product.upload.image') }}", // You may need to create a dedicated route for brand image upload
    paramName: "file",
    maxFiles: 1,
    acceptedFiles: 'image/*',
    addRemoveLinks: true,
    headers: {
        'X-CSRF-TOKEN': '{{ csrf_token() }}'
    },
    success: function(file, response) {
    document.getElementById('image-hidden').value = response.fileName;
    }
});

const logoDropzone = new Dropzone("#logo-dropzone", {
    url: "{{ route('product.upload.image') }}", // You may need to create a dedicated route for brand logo upload
    paramName: "file",
    maxFiles: 1,
    acceptedFiles: 'image/*',
    addRemoveLinks: true,
    headers: {
        'X-CSRF-TOKEN': '{{ csrf_token() }}'
    },
    success: function(file, response) {
    document.getElementById('logo-hidden').value = response.fileName;
    }
});
</script>
@endpush
