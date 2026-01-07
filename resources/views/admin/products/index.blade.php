@extends('layouts.admin')

@section('title', 'Products Management')

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-sm-6">
            <h1 class="m-0">Products</h1>
        </div>
        <div class="col-sm-6 text-right">
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add New Product
            </a>
            <a href="{{ route('admin.products.export') }}" class="btn btn-success">
                <i class="fas fa-file-export"></i> Export CSV
            </a>
            <button type="button" class="btn btn-info" data-toggle="modal" data-target="#bulkActionModal">
                <i class="fas fa-tasks"></i> Bulk Actions
            </button>
        </div>
    </div>

    <!-- Filters Card -->
    <div class="card mb-3">
        <div class="card-body">
            <form action="{{ route('admin.products.index') }}" method="GET" id="filterForm">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="search">Search</label>
                            <input type="text"
                                   class="form-control"
                                   id="search"
                                   name="search"
                                   value="{{ request('search') }}"
                                   placeholder="Name, SKU, Brand...">
                        </div>
                    </div>

                    <div class="col-md-2">
                        <div class="form-group">
                            <label for="category">Category</label>
                            <select class="form-control" id="category" name="category">
                                <option value="all">All Categories</option>
                                @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <div class="form-group">
                            <label for="status">Status</label>
                            <select class="form-control" id="status" name="status">
                                <option value="">All Status</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                <option value="featured" {{ request('status') == 'featured' ? 'selected' : '' }}>Featured</option>
                                <option value="low_stock" {{ request('status') == 'low_stock' ? 'selected' : '' }}>Low Stock</option>
                                <option value="out_of_stock" {{ request('status') == 'out_of_stock' ? 'selected' : '' }}>Out of Stock</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <div class="form-group">
                            <label for="skin_type">Skin Type</label>
                            <select class="form-control" id="skin_type" name="skin_type">
                                <option value="all">All Skin Types</option>
                                @foreach($skinTypes as $type)
                                <option value="{{ $type }}" {{ request('skin_type') == $type ? 'selected' : '' }}>
                                    {{ $type }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <div class="d-flex">
                                <button type="submit" class="btn btn-primary mr-2 flex-fill">
                                    <i class="fas fa-filter"></i> Apply Filters
                                </button>
                                <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-times"></i> Clear
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Bulk Action Modal -->
    <div class="modal fade" id="bulkActionModal" tabindex="-1" role="dialog" aria-labelledby="bulkActionModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="bulkActionModalLabel">Bulk Actions</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('admin.products.bulk-update') }}" method="POST" id="bulkActionForm">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="action">Select Action</label>
                            <select class="form-control" id="action" name="action" required>
                                <option value="">-- Select Action --</option>
                                <option value="activate">Activate Selected</option>
                                <option value="deactivate">Deactivate Selected</option>
                                <option value="featured">Mark as Featured</option>
                                <option value="unfeatured">Unmark as Featured</option>
                                <option value="delete">Delete Selected</option>
                            </select>
                        </div>

                        <div class="form-group" id="stockGroup" style="display: none;">
                            <label for="stock_value">Stock Quantity</label>
                            <input type="number" class="form-control" id="stock_value" name="stock_value" min="0" value="0">
                        </div>

                        <div id="selectedCount" class="alert alert-info">
                            No products selected
                        </div>
                        <input type="hidden" name="product_ids" id="bulkProductIds">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Apply Action</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Products Card -->
    <div class="card">
        <div class="card-body">
            @if($products->isEmpty())
            <div class="text-center py-5">
                <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                <p class="text-muted">No products found. Create your first product!</p>
                <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Create Product
                </a>
            </div>
            @else
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="thead-dark">
                        <tr>
                            <th width="50">
                                <input type="checkbox" id="selectAll">
                            </th>
                            <th width="80">Image</th>
                            <th>Product Info</th>
                            <th>SKU</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                        <tr>
                            <td>
                                <input type="checkbox" class="product-checkbox" value="{{ $product->id }}">
                            </td>
                            <td>
                                @if($product->image)
                                    <img src="{{ asset('storage/products/' . $product->image) }}"
                                         alt="{{ $product->name }}"
                                         class="img-thumbnail"
                                         style="width: 60px; height: 60px; object-fit: cover;">
                                @else
                                    <div class="bg-light d-flex align-items-center justify-content-center"
                                         style="width: 60px; height: 60px;">
                                        <i class="fas fa-image text-muted fa-2x"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $product->name }}</strong>
                                <br>
                                <small class="text-muted">{{ $product->brand }}</small>
                                <br>
                                <span class="badge badge-secondary">{{ $product->skin_type }}</span>
                            </td>
                            <td>
                                <code>{{ $product->sku }}</code>
                                @if($product->barcode)
                                    <br>
                                    <small>Barcode: {{ $product->barcode }}</small>
                                @endif
                            </td>
                            <td>
                                @if($product->category)
                                    <span class="badge badge-info">{{ $product->category->name }}</span>
                                @else
                                    <span class="badge badge-warning">No Category</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex flex-column">
                                    @if($product->discount_price)
                                        <span class="text-danger font-weight-bold">
                                            Rp {{ number_format($product->discount_price, 0, ',', '.') }}
                                        </span>
                                        <span class="text-muted text-decoration-line-through small">
                                            Rp {{ number_format($product->price, 0, ',', '.') }}
                                        </span>
                                        <span class="badge badge-danger mt-1">
                                            Save {{ $product->discount_percentage }}%
                                        </span>
                                    @else
                                        <span class="font-weight-bold">
                                            Rp {{ number_format($product->price, 0, ',', '.') }}
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    @if($product->stock == 0)
                                        <span class="badge badge-danger">Out of Stock</span>
                                    @elseif($product->stock < 10)
                                        <span class="badge badge-warning">{{ $product->stock }}</span>
                                    @else
                                        <span class="badge badge-success">{{ $product->stock }}</span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div class="d-flex flex-column">
                                    @if($product->is_active)
                                        <span class="badge badge-success mb-1">Active</span>
                                    @else
                                        <span class="badge badge-danger mb-1">Inactive</span>
                                    @endif

                                    @if($product->is_featured)
                                        <span class="badge badge-primary">Featured</span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.products.show', $product->id) }}"
                                       class="btn btn-info" title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.products.edit', $product->id) }}"
                                       class="btn btn-primary" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.products.destroy', $product->id) }}"
                                          method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="btn btn-danger"
                                                title="Delete"
                                                onclick="return confirm('Are you sure? This will delete the product permanently.')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-3">
                <div>
                    Showing {{ $products->firstItem() }} to {{ $products->lastItem() }} of {{ $products->total() }} entries
                    @if(request()->has('search') || request()->has('status') || request()->has('category') || request()->has('skin_type'))
                        (Filtered)
                    @endif
                </div>
                <div>
                    {{ $products->withQueryString()->links() }}
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.table tbody tr:hover {
    background-color: #f5f5f5;
}
.badge {
    font-size: 85%;
}
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    // Select All functionality
    $('#selectAll').change(function() {
        $('.product-checkbox').prop('checked', this.checked);
        updateSelectedCount();
    });

    // Update selected count
    $('.product-checkbox').change(function() {
        updateSelectedCount();
    });

    function updateSelectedCount() {
        const selectedIds = $('.product-checkbox:checked').map(function() {
            return this.value;
        }).get();

        $('#selectedCount').text(selectedIds.length + ' products selected');
        $('#bulkProductIds').val(selectedIds.join(','));
    }

    // Show/hide stock input based on action
    $('#action').change(function() {
        if ($(this).val() === 'update_stock') {
            $('#stockGroup').show();
        } else {
            $('#stockGroup').hide();
        }
    });

    // Bulk action form submission
    $('#bulkActionForm').submit(function(e) {
        const action = $('#action').val();
        const selectedIds = $('#bulkProductIds').val();

        if (!action) {
            e.preventDefault();
            alert('Please select an action');
            return false;
        }

        if (!selectedIds) {
            e.preventDefault();
            alert('Please select at least one product');
            return false;
        }

        if (action === 'delete') {
            if (!confirm('Are you sure you want to delete selected products? This action cannot be undone.')) {
                e.preventDefault();
                return false;
            }
        }
    });

    // Auto-submit filters on change (optional)
    $('#category, #status, #skin_type').change(function() {
        $('#filterForm').submit();
    });
});
</script>
@endpush
