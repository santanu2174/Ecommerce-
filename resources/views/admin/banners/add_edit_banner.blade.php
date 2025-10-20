@extends('admin.layout.layout')

@section('content')
<div class="container-fluid py-4">
    <h2 class="mb-4 fw-bold text-dark">@if(isset($banner)) Edit Banner @else Add Banner @endif</h2>
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body p-4">
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form method="POST" action="@if(isset($banner)){{ route('admin.banners.update', $banner->id) }}@else{{ route('admin.banners.store') }}@endif" enctype="multipart/form-data">
                @csrf
                @if(isset($banner))
                    @method('PUT')
                @endif
                <div class="mb-3">
                    <label for="image" class="form-label">Banner Image</label>
                    <input type="file" class="form-control" id="image" name="image">
                    @if(isset($banner) && !empty($banner->image))
                        <div class="mt-2">
                            <a href="{{ asset('front/images/banners/' . $banner->image) }}" target="_blank">
                                <img src="{{ asset('front/images/banners/' . $banner->image) }}" alt="Banner Image" style="max-width: 200px; max-height: 120px; border: 1px solid #ddd; background: #f8f9fa;">
                            </a>
                        </div>
                    @endif
                </div>
                <div class="mb-3">
                    <label for="type" class="form-label">Type</label>
                    <select class="form-select" id="type" name="type" required>
                        <option value="">Select Type</option>
                        <option value="Slider" @if(old('type', $banner->type ?? '') == 'Slider') selected @endif>Slider</option>
                        <option value="Fix" @if(old('type', $banner->type ?? '') == 'Fix') selected @endif>Fix</option>
                        <option value="Logo" @if(old('type', $banner->type ?? '') == 'Logo') selected @endif>Logo</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="link" class="form-label">Link</label>
                    <input type="text" class="form-control" id="link" name="link" value="{{ old('link', $banner->link ?? '') }}">
                </div>
                <div class="mb-3">
                    <label for="alt" class="form-label">Alt Text</label>
                    <input type="text" class="form-control" id="alt" name="alt" value="{{ old('alt', $banner->alt ?? '') }}">
                </div>
                <div class="mb-3">
                    <label for="sort" class="form-label">Sort Order</label>
                    <input type="number" class="form-control" id="sort" name="sort" value="{{ old('sort', $banner->sort ?? '') }}" min="1">
                </div>
                <div class="mb-3">
                    <label for="title" class="form-label">Title</label>
                    <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $banner->title ?? '') }}" required>
                </div>
                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="1" @if(old('status', $banner->status ?? 1) == 1) selected @endif>Active</option>
                        <option value="0" @if(old('status', $banner->status ?? 1) == 0) selected @endif>Inactive</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">@if(isset($banner)) Update Banner @else Add Banner @endif</button>
                <a href="{{ route('admin.banners.index') }}" class="btn btn-secondary ms-2">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection
