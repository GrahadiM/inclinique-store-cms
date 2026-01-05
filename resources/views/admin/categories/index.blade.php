@extends('layouts.admin')

@section('title', 'Manajemen Kategori')

@section('content')
    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-sm-6">
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tambah Kategori Baru
                </a>
                <button type="button" class="btn btn-info" id="bulkActionBtn" disabled data-toggle="modal" data-target="#bulkActionModal">
                    <i class="fas fa-tasks"></i> Aksi Massal
                </button>
            </div>
        </div>

        <!-- Bulk Action Modal -->
        <div class="modal fade" id="bulkActionModal" tabindex="-1" role="dialog" aria-labelledby="bulkActionModalLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="bulkActionModalLabel">Aksi Massal</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form action="{{ route('admin.categories.bulk-update') }}" method="POST" id="bulkActionForm">
                        @csrf
                        <div class="modal-body">
                            <div class="form-group">
                                <label for="action">Pilih Aksi</label>
                                <select class="form-control" id="action" name="action" required>
                                    <option value="">-- Pilih Aksi --</option>
                                    <option value="activate">Aktifkan yang Dipilih</option>
                                    <option value="deactivate">Nonaktifkan yang Dipilih</option>
                                    <option value="delete">Hapus yang Dipilih</option>
                                </select>
                            </div>
                            <div id="selectedCount" class="alert alert-info">
                                <i class="fas fa-info-circle"></i> Belum ada kategori yang dipilih
                            </div>
                            <input type="hidden" name="category_ids" id="bulkCategoryIds">
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                            <button type="submit" class="btn btn-primary" id="applyBulkAction" disabled>Terapkan Aksi</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Statistics Card -->
        <div class="card mb-3">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 col-sm-6">
                        <div class="info-box">
                            <span class="info-box-icon bg-info"><i class="fas fa-folder"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Total Kategori</span>
                                <span class="info-box-number">{{ $categories->total() }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="info-box">
                            <span class="info-box-icon bg-success"><i class="fas fa-layer-group"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Kategori Utama</span>
                                <span class="info-box-number">{{ \App\Models\Category::whereNull('parent_id')->count() }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="info-box">
                            <span class="info-box-icon bg-warning"><i class="fas fa-sitemap"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Sub-Kategori</span>
                                <span class="info-box-number">{{ \App\Models\Category::whereNotNull('parent_id')->count() }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="info-box">
                            <span class="info-box-icon bg-danger"><i class="fas fa-ban"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Tidak Aktif</span>
                                <span class="info-box-number">{{ \App\Models\Category::where('is_active', false)->count() }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters Card -->
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="fas fa-filter"></i> Filter Kategori</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.categories.index') }}" method="GET" id="filterForm">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="search"><i class="fas fa-search"></i> Cari</label>
                                <input type="text" class="form-control" id="search" name="search"
                                    value="{{ request('search') }}" placeholder="Nama, deskripsi...">
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="status"><i class="fas fa-power-off"></i> Status</label>
                                <select class="form-control" id="status" name="status">
                                    <option value="all">Semua Status</option>
                                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="parent"><i class="fas fa-sitemap"></i> Jenis Kategori</label>
                                <select class="form-control" id="parent" name="parent">
                                    <option value="all">Semua Jenis</option>
                                    <option value="main" {{ request('parent') == 'main' ? 'selected' : '' }}>Kategori Utama</option>
                                    <option value="sub" {{ request('parent') == 'sub' ? 'selected' : '' }}>Sub-Kategori</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>&nbsp;</label>
                                <div class="d-flex">
                                    <button type="submit" class="btn btn-primary mr-2 flex-fill">
                                        <i class="fas fa-filter"></i> Terapkan Filter
                                    </button>
                                    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-times"></i> Reset
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Table Card -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="fas fa-list"></i> Daftar Kategori</h5>
            </div>
            <div class="card-body">
                @if ($categories->isEmpty())
                    <div class="text-center py-5">
                        <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Belum ada kategori. Buat kategori pertama Anda!</p>
                        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Buat Kategori
                        </a>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="thead-dark">
                                <tr>
                                    <th width="50" class="text-center">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input" id="selectAll">
                                            <label class="custom-control-label" for="selectAll"></label>
                                        </div>
                                    </th>
                                    <th width="80">Gambar</th>
                                    <th>Nama Kategori</th>
                                    <th>Slug</th>
                                    <th>Parent</th>
                                    <th width="100" class="text-center">Produk</th>
                                    <th width="100" class="text-center">Status</th>
                                    <th width="180" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($categories as $category)
                                    <tr>
                                        <td class="text-center align-middle">
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" class="custom-control-input category-checkbox"
                                                    id="category_{{ $category->id }}" value="{{ $category->id }}">
                                                <label class="custom-control-label" for="category_{{ $category->id }}"></label>
                                            </div>
                                        </td>
                                        <td class="align-middle">
                                            @if ($category->image)
                                                <img src="{{ asset('storage/' . $category->image) }}"
                                                    alt="{{ $category->name }}" class="img-thumbnail"
                                                    style="width: 60px; height: 60px; object-fit: cover;">
                                            @else
                                                <div class="bg-light d-flex align-items-center justify-content-center rounded"
                                                    style="width: 60px; height: 60px;">
                                                    <i class="fas fa-folder text-muted fa-2x"></i>
                                                </div>
                                            @endif
                                        </td>
                                        <td class="align-middle">
                                            <div>
                                                <strong class="d-block">{{ $category->name }}</strong>
                                                @if ($category->description)
                                                    <small class="text-muted d-block">
                                                        {{ Str::limit($category->description, 80) }}
                                                    </small>
                                                @endif
                                                @if ($category->children->count() > 0)
                                                    <small class="text-info">
                                                        <i class="fas fa-sitemap"></i>
                                                        {{ $category->children->count() }} sub-kategori
                                                    </small>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="align-middle">
                                            <code class="bg-light p-1 rounded">{{ $category->slug }}</code>
                                        </td>
                                        <td class="align-middle">
                                            @if ($category->parent)
                                                <span class="badge badge-info">{{ $category->parent->name }}</span>
                                            @else
                                                <span class="badge badge-secondary">Kategori Utama</span>
                                            @endif
                                        </td>
                                        <td class="text-center align-middle">
                                            <span class="badge badge-pill badge-primary" style="font-size: 14px;">
                                                {{ $category->products_count ?? $category->products()->count() }}
                                            </span>
                                        </td>
                                        <td class="text-center align-middle">
                                            @if ($category->is_active)
                                                <span class="badge badge-success badge-pill">Aktif</span>
                                            @else
                                                <span class="badge badge-danger badge-pill">Tidak Aktif</span>
                                            @endif
                                        </td>
                                        <td class="text-center align-middle">
                                            <div class="btn-group-vertical btn-group-sm" role="group">
                                                <div class="btn-group btn-group-sm" role="group">
                                                    <a href="{{ route('admin.categories.show', $category->id) }}"
                                                        class="btn btn-info" title="Lihat Detail" data-toggle="tooltip">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('admin.categories.edit', $category->id) }}"
                                                        class="btn btn-primary" title="Edit" data-toggle="tooltip">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <button type="button"
                                                            class="btn {{ $category->is_active ? 'btn-warning' : 'btn-success' }} toggle-status-btn"
                                                            title="{{ $category->is_active ? 'Nonaktifkan' : 'Aktifkan' }}"
                                                            data-toggle="tooltip"
                                                            data-id="{{ $category->id }}"
                                                            data-status="{{ $category->is_active ? 1 : 0 }}">
                                                        <i class="fas fa-power-off"></i>
                                                    </button>
                                                    <button type="button"
                                                            class="btn btn-danger delete-btn"
                                                            title="Hapus"
                                                            data-toggle="tooltip"
                                                            data-id="{{ $category->id }}"
                                                            data-name="{{ $category->name }}">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="row mt-3">
                        <div class="col-md-6">
                            <div class="dataTables_info">
                                Menampilkan {{ $categories->firstItem() }} sampai {{ $categories->lastItem() }} dari
                                {{ $categories->total() }} data
                                @if (request()->has('search') || request()->has('status') || request()->has('parent'))
                                    <br><small class="text-muted">(Hasil Filter)</small>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex justify-content-end">
                                @if ($categories->hasPages())
                                    <nav aria-label="Page navigation">
                                        <ul class="pagination pagination-sm m-0">
                                            {{-- Previous Page Link --}}
                                            @if ($categories->onFirstPage())
                                                <li class="page-item disabled">
                                                    <span class="page-link">&laquo;</span>
                                                </li>
                                            @else
                                                <li class="page-item">
                                                    <a class="page-link" href="{{ $categories->previousPageUrl() }}" rel="prev">&laquo;</a>
                                                </li>
                                            @endif

                                            {{-- Pagination Elements --}}
                                            @php
                                                $elements = $categories->links()->elements;
                                                $currentPage = $categories->currentPage();
                                                $lastPage = $categories->lastPage();
                                            @endphp

                                            {{-- Show first page and ellipsis --}}
                                            @if($currentPage > 3)
                                                <li class="page-item">
                                                    <a class="page-link" href="{{ $categories->url(1) }}">1</a>
                                                </li>
                                                @if($currentPage > 4)
                                                    <li class="page-item disabled">
                                                        <span class="page-link">...</span>
                                                    </li>
                                                @endif
                                            @endif

                                            {{-- Show pages around current page --}}
                                            @for($page = max(1, $currentPage - 2); $page <= min($lastPage, $currentPage + 2); $page++)
                                                @if($page == $currentPage)
                                                    <li class="page-item active">
                                                        <span class="page-link">{{ $page }}</span>
                                                    </li>
                                                @else
                                                    <li class="page-item">
                                                        <a class="page-link" href="{{ $categories->url($page) }}">{{ $page }}</a>
                                                    </li>
                                                @endif
                                            @endfor

                                            {{-- Show last page and ellipsis --}}
                                            @if($currentPage < $lastPage - 2)
                                                @if($currentPage < $lastPage - 3)
                                                    <li class="page-item disabled">
                                                        <span class="page-link">...</span>
                                                    </li>
                                                @endif
                                                <li class="page-item">
                                                    <a class="page-link" href="{{ $categories->url($lastPage) }}">{{ $lastPage }}</a>
                                                </li>
                                            @endif

                                            {{-- Next Page Link --}}
                                            @if ($categories->hasMorePages())
                                                <li class="page-item">
                                                    <a class="page-link" href="{{ $categories->nextPageUrl() }}" rel="next">&raquo;</a>
                                                </li>
                                            @else
                                                <li class="page-item disabled">
                                                    <span class="page-link">&raquo;</span>
                                                </li>
                                            @endif
                                        </ul>
                                    </nav>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModalLabel">Konfirmasi Hapus</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menghapus kategori "<span id="categoryName"></span>"?</p>
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i>
                        <strong>Perhatian:</strong> Tindakan ini tidak dapat dibatalkan.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <form id="deleteForm" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .info-box {
            box-shadow: 0 0 1px rgba(0, 0, 0, .125), 0 1px 3px rgba(0, 0, 0, .2);
            border-radius: .25rem;
            background: #fff;
            display: flex;
            margin-bottom: 0;
            min-height: 80px;
            padding: .5rem;
            position: relative;
            width: 100%;
        }

        .info-box .info-box-icon {
            border-radius: .25rem;
            align-items: center;
            display: flex;
            font-size: 1.875rem;
            justify-content: center;
            text-align: center;
            width: 70px;
        }

        .info-box .info-box-content {
            display: flex;
            flex-direction: column;
            justify-content: center;
            line-height: 1.8;
            flex: 1;
            padding: 0 10px;
        }

        .info-box .info-box-text {
            display: block;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .info-box .info-box-number {
            display: block;
            font-weight: 700;
            font-size: 1.5rem;
        }

        .table tbody tr:hover {
            background-color: #f8f9fa;
        }

        .table td.align-middle {
            vertical-align: middle !important;
        }

        .custom-control-input:checked~.custom-control-label::before {
            background-color: #007bff;
            border-color: #007bff;
        }

        .btn-group-vertical > .btn-group:not(:first-child):not(:last-child) > .btn {
            border-radius: 0;
        }

        .btn-group-vertical > .btn-group:first-child:not(:last-child) > .btn:last-child {
            border-bottom-right-radius: 0;
            border-bottom-left-radius: 0;
        }

        .btn-group-vertical > .btn-group:last-child:not(:first-child) > .btn:first-child {
            border-top-right-radius: 0;
            border-top-left-radius: 0;
        }

        .badge-pill {
            padding: 0.5em 0.8em;
            font-size: 12px;
        }

        .pagination .page-item.active .page-link {
            background-color: #007bff;
            border-color: #007bff;
        }

        .pagination .page-link {
            color: #007bff;
        }

        .pagination .page-link:hover {
            color: #0056b3;
            background-color: #e9ecef;
            border-color: #dee2e6;
        }

        .dataTables_info {
            padding-top: 0.75em;
            font-size: 14px;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .btn-group-vertical {
                flex-direction: row !important;
            }

            .btn-group-sm > .btn {
                padding: 0.25rem 0.5rem;
                font-size: 0.875rem;
            }

            .info-box {
                min-height: 70px;
                margin-bottom: 1rem;
            }

            .info-box .info-box-icon {
                width: 50px;
                font-size: 1.5rem;
            }

            .info-box .info-box-number {
                font-size: 1.2rem;
            }
        }
    </style>
@endpush

@push('scripts')
    <script>
        $(document).ready(function() {
            // Initialize tooltips
            $('[data-toggle="tooltip"]').tooltip();

            // Category IDs storage
            let selectedCategoryIds = [];

            // Select All functionality
            $('#selectAll').change(function() {
                const isChecked = this.checked;
                $('.category-checkbox').prop('checked', isChecked);

                if (isChecked) {
                    selectedCategoryIds = $('.category-checkbox').map(function() {
                        return this.value;
                    }).get();
                } else {
                    selectedCategoryIds = [];
                }

                updateBulkActionButton();
                updateSelectedCount();
            });

            // Individual checkbox change
            $('.category-checkbox').change(function() {
                const categoryId = this.value;

                if (this.checked) {
                    if (!selectedCategoryIds.includes(categoryId)) {
                        selectedCategoryIds.push(categoryId);
                    }
                } else {
                    selectedCategoryIds = selectedCategoryIds.filter(id => id !== categoryId);
                }

                // Update select all checkbox
                $('#selectAll').prop('checked',
                    selectedCategoryIds.length === $('.category-checkbox').length
                );

                updateBulkActionButton();
                updateSelectedCount();
            });

            function updateSelectedCount() {
                const count = selectedCategoryIds.length;
                const message = count > 0
                    ? `${count} kategori dipilih`
                    : '<i class="fas fa-info-circle"></i> Belum ada kategori yang dipilih';

                $('#selectedCount').html(message);
                $('#bulkCategoryIds').val(selectedCategoryIds.join(','));
            }

            function updateBulkActionButton() {
                const hasSelection = selectedCategoryIds.length > 0;
                $('#bulkActionBtn').prop('disabled', !hasSelection);
                $('#applyBulkAction').prop('disabled', !hasSelection);

                if (hasSelection) {
                    $('#bulkActionBtn').removeClass('btn-secondary').addClass('btn-info');
                } else {
                    $('#bulkActionBtn').removeClass('btn-info').addClass('btn-secondary');
                }
            }

            // Bulk action form submission
            $('#bulkActionForm').submit(function(e) {
                const action = $('#action').val();

                if (!action) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'warning',
                        title: 'Peringatan',
                        text: 'Silakan pilih aksi terlebih dahulu',
                        confirmButtonColor: '#3085d6',
                    });
                    return false;
                }

                if (selectedCategoryIds.length === 0) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'warning',
                        title: 'Peringatan',
                        text: 'Silakan pilih minimal satu kategori',
                        confirmButtonColor: '#3085d6',
                    });
                    return false;
                }

                if (action === 'delete') {
                    e.preventDefault();
                    Swal.fire({
                        title: 'Konfirmasi Hapus Massal',
                        html: `Apakah Anda yakin ingin menghapus <strong>${selectedCategoryIds.length}</strong> kategori yang dipilih?<br><br>
                              <div class="alert alert-danger small">
                                  <i class="fas fa-exclamation-triangle"></i>
                                  <strong>Perhatian:</strong> Tindakan ini tidak dapat dibatalkan!
                              </div>`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Ya, Hapus!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Submit form if confirmed
                            $(this).off('submit').submit();
                        }
                    });
                }
            });

            // Toggle status with AJAX
            $('.toggle-status-btn').click(function() {
                const categoryId = $(this).data('id');
                const currentStatus = $(this).data('status');
                const newStatus = currentStatus ? 0 : 1;
                const actionText = newStatus ? 'mengaktifkan' : 'menonaktifkan';

                Swal.fire({
                    title: 'Konfirmasi',
                    html: `Apakah Anda yakin ingin ${actionText} kategori ini?`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `/admin/categories/${categoryId}/toggle-status`,
                            type: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}',
                                _method: 'POST'
                            },
                            success: function(response) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil!',
                                    text: response.message,
                                    timer: 1500,
                                    showConfirmButton: false
                                }).then(() => {
                                    location.reload();
                                });
                            },
                            error: function(xhr) {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error!',
                                    text: response.message ?? 'Terjadi kesalahan saat mengubah status kategori.',
                                    confirmButtonColor: '#3085d6',
                                });
                            }
                        });
                    }
                });
            });

            // Delete category with confirmation modal
            $('.delete-btn').click(function() {
                const categoryId = $(this).data('id');
                const categoryName = $(this).data('name');

                $('#categoryName').text(categoryName);
                $('#deleteForm').attr('action', `/admin/categories/${categoryId}`);

                $('#deleteModal').modal('show');
            });

            // Auto-submit filters on change (optional)
            $('#status, #parent').change(function() {
                $('#filterForm').submit();
            });

            // Clear bulk selection when modal is closed
            $('#bulkActionModal').on('hidden.bs.modal', function() {
                $('#action').val('');
            });

            // Initialize with empty selection
            updateBulkActionButton();
            updateSelectedCount();
        });
    </script>
@endpush
