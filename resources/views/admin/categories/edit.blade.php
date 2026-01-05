@extends('layouts.admin')

@section('title', 'Edit Category')

@section('content')
    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-sm-6">
                <h1 class="m-0">Edit Category: {{ $category->name }}</h1>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to List
                </a>
                <a href="{{ route('admin.categories.show', $category->id) }}" class="btn btn-info">
                    <i class="fas fa-eye"></i> View
                </a>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Edit Category Details</h3>
                    </div>
                    <form action="{{ route('admin.categories.update', $category->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name">Category Name *</label>
                                        <input type="text" class="form-control @error('name') is-invalid @enderror"
                                            id="name" name="name" value="{{ old('name', $category->name) }}"
                                            required>
                                        @error('name')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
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
                                                    {{ old('parent_id', $category->parent_id) == $parent->id ? 'selected' : '' }}
                                                    {{ $parent->id == $category->id ? 'disabled' : '' }}>
                                                    {{ $parent->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('parent_id')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="description">Description</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description"
                                    rows="3">{{ old('description', $category->description) }}</textarea>
                                @error('description')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="image">Category Image</label>

                                @if ($category->image)
                                    <div class="mb-3">
                                        <strong>Current Image:</strong>
                                        <div class="mt-2">
                                            <img src="{{ asset('storage/' . $category->image) }}"
                                                alt="{{ $category->name }}" class="img-thumbnail"
                                                style="max-height: 150px;">
                                            <div class="mt-2">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="remove_image"
                                                        name="remove_image" value="1">
                                                    <label class="custom-control-label text-danger" for="remove_image">
                                                        Remove current image
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <div class="custom-file">
                                    <input type="file" class="custom-file-input @error('image') is-invalid @enderror"
                                        id="image" name="image" accept="image/*">
                                    <label class="custom-file-label" for="image">
                                        {{ $category->image ? 'Replace image...' : 'Choose image...' }}
                                    </label>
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
                                                name="is_active" value="1"
                                                {{ old('is_active', $category->is_active) ? 'checked' : '' }}>
                                            <label class="custom-control-label" for="is_active">Active</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Category
                            </button>
                            <button type="reset" class="btn btn-secondary">
                                <i class="fas fa-undo"></i> Reset Changes
                            </button>

                            <button type="button" class="btn btn-danger float-right" data-toggle="modal"
                                data-target="#deleteModal">
                                <i class="fas fa-trash"></i> Delete Category
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Category Info</h3>
                    </div>
                    <div class="card-body">
                        <dl class="row">
                            <dt class="col-sm-5">Created:</dt>
                            <dd class="col-sm-7">{{ $category->created_at->format('d M Y, H:i') }}</dd>

                            <dt class="col-sm-5">Last Updated:</dt>
                            <dd class="col-sm-7">{{ $category->updated_at->format('d M Y, H:i') }}</dd>

                            <dt class="col-sm-5">Slug:</dt>
                            <dd class="col-sm-7"><code>{{ $category->slug }}</code></dd>

                            <dt class="col-sm-5">Total Products:</dt>
                            <dd class="col-sm-7">
                                <span class="badge badge-primary">{{ $category->products->count() }}</span>
                            </dd>

                            <dt class="col-sm-5">Sub-categories:</dt>
                            <dd class="col-sm-7">
                                <span class="badge badge-info">{{ $category->children->count() }}</span>
                            </dd>
                        </dl>

                        @if ($category->children->count() > 0)
                            <h6>Sub-categories:</h6>
                            <ul class="list-unstyled">
                                @foreach ($category->children as $child)
                                    <li>
                                        <i class="fas fa-folder text-info"></i>
                                        <a href="{{ route('admin.categories.edit', $child->id) }}">
                                            {{ $child->name }}
                                        </a>
                                        <span class="badge badge-secondary">{{ $child->products->count() }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModalLabel">Confirm Delete</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-danger">
                        <h5><i class="fas fa-exclamation-triangle"></i> Warning!</h5>
                        <p>Are you sure you want to delete this category?</p>

                        @if ($category->products->count() > 0)
                            <div class="alert alert-warning mt-2">
                                <strong>Note:</strong> This category contains {{ $category->products->count() }} products.
                                Deleting it will also remove all associated products!
                            </div>
                        @endif

                        @if ($category->children->count() > 0)
                            <div class="alert alert-warning mt-2">
                                <strong>Note:</strong> This category has {{ $category->children->count() }} sub-categories.
                                They will also be deleted!
                            </div>
                        @endif
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST"
                        class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash"></i> Delete Permanently
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Image preview for new image
        $(document).ready(function() {
            $('#image').change(function() {
                if (this.files && this.files[0]) {
                    var reader = new FileReader();

                    reader.onload = function(e) {
                        $('#imagePreview').html(
                            '<div class="alert alert-info mt-2">' +
                            '<strong>New Image Preview:</strong><br>' +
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

            // Handle remove image checkbox
            $('#remove_image').change(function() {
                if (this.checked) {
                    $('#image').prop('disabled', true);
                    $('.custom-file-label').text('Image will be removed');
                } else {
                    $('#image').prop('disabled', false);
                    $('.custom-file-label').text('Replace image...');
                }
            });
        });
    </script>
@endpush
