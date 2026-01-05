@extends('layouts.admin')

@section('title', 'Create Category')

@section('content')
    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-sm-6">
                <h1 class="m-0">Create New Category</h1>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to List
                </a>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Category Details</h3>
                    </div>
                    <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name">Category Name *</label>
                                        <input type="text" class="form-control @error('name') is-invalid @enderror"
                                            id="name" name="name" value="{{ old('name') }}"
                                            placeholder="e.g., Cleanser, Moisturizer, Serum" required>
                                        @error('name')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                        <small class="form-text text-muted">
                                            The name is how it appears on your site.
                                        </small>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="parent_id">Parent Category</label>
                                        <select class="form-control @error('parent_id') is-invalid @enderror" id="parent_id"
                                            name="parent_id">
                                            <option value="">-- No Parent --</option>
                                            @foreach ($parentCategories as $parent)
                                                <option value="{{ $parent->id }}"
                                                    {{ old('parent_id') == $parent->id ? 'selected' : '' }}>
                                                    {{ $parent->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('parent_id')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                        <small class="form-text text-muted">
                                            Categories can have a hierarchy. You might have a "Skincare" category with
                                            "Cleanser", "Moisturizer" sub-categories.
                                        </small>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="description">Description</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description"
                                    rows="3" placeholder="Describe this category...">{{ old('description') }}</textarea>
                                @error('description')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                                <small class="form-text text-muted">
                                    The description is not prominent by default; however, some themes may show it.
                                </small>
                            </div>

                            <div class="form-group">
                                <label for="image">Category Image</label>
                                <div class="custom-file">
                                    <input type="file" class="custom-file-input @error('image') is-invalid @enderror"
                                        id="image" name="image" accept="image/*">
                                    <label class="custom-file-label" for="image">Choose image</label>
                                    @error('image')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <small class="form-text text-muted">
                                    Recommended size: 400x400px. Max file size: 2MB.
                                </small>
                                <div class="mt-2" id="imagePreview"></div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <div class="custom-control custom-switch">
                                            <input type="checkbox" class="custom-control-input" id="is_active"
                                                name="is_active" value="1" {{ old('is_active', 1) ? 'checked' : '' }}>
                                            <label class="custom-control-label" for="is_active">Active</label>
                                        </div>
                                        <small class="form-text text-muted">
                                            Inactive categories won't be displayed on the website.
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Create Category
                            </button>
                            <button type="reset" class="btn btn-secondary">
                                <i class="fas fa-undo"></i> Reset
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Tips</h3>
                    </div>
                    <div class="card-body">
                        <h5><i class="fas fa-lightbulb text-warning"></i> Best Practices</h5>
                        <ul class="mb-3">
                            <li>Use clear, descriptive names</li>
                            <li>Keep categories broad for skincare</li>
                            <li>Consider skin type categories (Oily, Dry, Sensitive)</li>
                            <li>Use consistent naming conventions</li>
                        </ul>

                        <h5><i class="fas fa-tags text-info"></i> Skincare Categories Ideas</h5>
                        <ul>
                            <li><strong>By Product Type:</strong> Cleanser, Toner, Moisturizer, Serum, Sunscreen</li>
                            <li><strong>By Skin Type:</strong> For Oily Skin, For Dry Skin, For Sensitive Skin</li>
                            <li><strong>By Concern:</strong> Acne Treatment, Anti-Aging, Brightening, Hydration</li>
                            <li><strong>By Routine:</strong> Morning Routine, Night Routine, Weekly Treatment</li>
                        </ul>
                    </div>
                </div>

                <div class="card mt-3">
                    <div class="card-header">
                        <h3 class="card-title">Quick Stats</h3>
                    </div>
                    <div class="card-body">
                        <div class="small">
                            <p><i class="fas fa-folder text-primary"></i> Total Categories:
                                {{ \App\Models\Category::count() }}</p>
                            <p><i class="fas fa-layer-group text-success"></i> Main Categories:
                                {{ \App\Models\Category::whereNull('parent_id')->count() }}</p>
                            <p><i class="fas fa-boxes text-info"></i> Products in Categories:
                                {{ \App\Models\Product::count() }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Image preview
        $(document).ready(function() {
            $('#image').change(function() {
                if (this.files && this.files[0]) {
                    var reader = new FileReader();

                    reader.onload = function(e) {
                        $('#imagePreview').html(
                            '<div class="alert alert-info mt-2">' +
                            '<strong>Image Preview:</strong><br>' +
                            '<img src="' + e.target.result +
                            '" class="img-fluid mt-2" style="max-height: 200px;">' +
                            '</div>'
                        );
                    }

                    reader.readAsDataURL(this.files[0]);
                }
            });

            // Show file name in custom file input
            $('.custom-file-input').on('change', function() {
                let fileName = $(this).val().split('\\').pop();
                $(this).next('.custom-file-label').addClass("selected").html(fileName);
            });
        });
    </script>
@endpush
