@extends('layouts.admin')

@section('title', 'Manajemen Kategori')

@section('content')
    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-sm-6">
                <h3 class="m-0">Daftar Kategori</h3>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tambah Kategori Baru
                </a>
                <button type="button" class="btn btn-info" data-toggle="modal" data-target="#bulkActionModal">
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
                                Belum ada kategori yang dipilih
                            </div>
                            <input type="hidden" name="category_ids" id="bulkCategoryIds">
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                            <button type="submit" class="btn btn-primary">Terapkan Aksi</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Filters Card -->
        <div class="card mb-3">
            <div class="card-body">

                <!-- Statistics -->
                <div class="row mt-4">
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
                                <span
                                    class="info-box-number">{{ \App\Models\Category::whereNull('parent_id')->count() }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="info-box">
                            <span class="info-box-icon bg-warning"><i class="fas fa-sitemap"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Sub-Kategori</span>
                                <span
                                    class="info-box-number">{{ \App\Models\Category::whereNotNull('parent_id')->count() }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="info-box">
                            <span class="info-box-icon bg-danger"><i class="fas fa-ban"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Tidak Aktif</span>
                                <span
                                    class="info-box-number">{{ \App\Models\Category::where('is_active', false)->count() }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.categories.index') }}" method="GET" id="filterForm">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="search">Cari</label>
                                <input type="text" class="form-control" id="search" name="search"
                                    value="{{ request('search') }}" placeholder="Nama, deskripsi...">
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="status">Status</label>
                                <select class="form-control" id="status" name="status">
                                    <option value="all">Semua Status</option>
                                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif
                                    </option>
                                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Tidak
                                        Aktif</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="parent">Jenis Kategori</label>
                                <select class="form-control" id="parent" name="parent">
                                    <option value="all">Semua Jenis</option>
                                    <option value="main" {{ request('parent') == 'main' ? 'selected' : '' }}>Kategori
                                        Utama</option>
                                    <option value="sub" {{ request('parent') == 'sub' ? 'selected' : '' }}>Sub-Kategori
                                    </option>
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
                                    <th width="50">
                                        <input type="checkbox" id="selectAll">
                                    </th>
                                    <th width="80">Gambar</th>
                                    <th>Nama Kategori</th>
                                    <th>Slug</th>
                                    <th>Parent</th>
                                    <th>Produk</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($categories as $category)
                                    <tr>
                                        <td>
                                            <input type="checkbox" class="category-checkbox"
                                                value="{{ $category->id }}">
                                        </td>
                                        <td>
                                            @if ($category->image)
                                                <img src="{{ asset('storage/' . $category->image) }}"
                                                    alt="{{ $category->name }}" class="img-thumbnail"
                                                    style="width: 60px; height: 60px; object-fit: cover;">
                                            @else
                                                <div class="bg-light d-flex align-items-center justify-content-center"
                                                    style="width: 60px; height: 60px;">
                                                    <i class="fas fa-folder text-muted fa-2x"></i>
                                                </div>
                                            @endif
                                        </td>
                                        <td>
                                            <strong>{{ $category->name }}</strong>
                                            @if ($category->description)
                                                <p class="text-muted mb-0 small">
                                                    {{ Str::limit($category->description, 100) }}</p>
                                            @endif
                                            @if ($category->children->count() > 0)
                                                <small class="text-info">
                                                    <i class="fas fa-sitemap"></i> Memiliki
                                                    {{ $category->children->count() }} sub-kategori
                                                </small>
                                            @endif
                                        </td>
                                        <td><code>{{ $category->slug }}</code></td>
                                        <td>
                                            @if ($category->parent)
                                                <span class="badge badge-info">{{ $category->parent->name }}</span>
                                            @else
                                                <span class="badge badge-secondary">Kategori Utama</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span
                                                class="badge badge-primary">{{ $category->products_count ?? $category->products()->count() }}</span>
                                        </td>
                                        <td>
                                            @if ($category->is_active)
                                                <span class="badge badge-success">Aktif</span>
                                            @else
                                                <span class="badge badge-danger">Tidak Aktif</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('admin.categories.show', $category->id) }}"
                                                    class="btn btn-info" title="Lihat Detail">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.categories.edit', $category->id) }}"
                                                    class="btn btn-primary" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('admin.categories.destroy', $category->id) }}"
                                                    method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger" title="Hapus"
                                                        onclick="return confirm('Apakah Anda yakin? Kategori ini akan dihapus permanen.')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>

                                            <!-- Quick Status Toggle -->
                                            <form action="{{ route('admin.categories.toggle-status', $category->id) }}"
                                                method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit"
                                                    class="btn btn-sm {{ $category->is_active ? 'btn-warning' : 'btn-success' }} mt-1"
                                                    title="{{ $category->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                                    <i class="fas fa-power-off"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div>
                            Menampilkan {{ $categories->firstItem() }} sampai {{ $categories->lastItem() }} dari
                            {{ $categories->total() }} data
                            @if (request()->has('search') || request()->has('status') || request()->has('parent'))
                                (Hasil Filter)
                            @endif
                        </div>
                        <div>
                            {{ $categories->withQueryString()->links() }}
                        </div>
                    </div>
                @endif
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
            margin-bottom: 1rem;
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
        }

        .table tbody tr:hover {
            background-color: #f5f5f5;
        }
    </style>
@endpush

@push('scripts')
    <script>
        $(document).ready(function() {
            // Select All functionality
            $('#selectAll').change(function() {
                $('.category-checkbox').prop('checked', this.checked);
                updateSelectedCount();
            });

            // Update selected count
            $('.category-checkbox').change(function() {
                updateSelectedCount();
                $('#selectAll').prop('checked',
                    $('.category-checkbox:checked').length === $('.category-checkbox').length
                );
            });

            function updateSelectedCount() {
                const selectedIds = $('.category-checkbox:checked').map(function() {
                    return this.value;
                }).get();

                const count = selectedIds.length;
                $('#selectedCount').text(count + ' kategori dipilih');
                $('#bulkCategoryIds').val(selectedIds.join(','));
            }

            // Bulk action form submission
            $('#bulkActionForm').submit(function(e) {
                const action = $('#action').val();
                const selectedIds = $('#bulkCategoryIds').val();

                if (!action) {
                    e.preventDefault();
                    alert('Silakan pilih aksi terlebih dahulu');
                    return false;
                }

                if (!selectedIds) {
                    e.preventDefault();
                    alert('Silakan pilih minimal satu kategori');
                    return false;
                }

                if (action === 'delete') {
                    if (!confirm(
                            'Apakah Anda yakin ingin menghapus kategori yang dipilih? Tindakan ini tidak dapat dibatalkan.'
                            )) {
                        e.preventDefault();
                        return false;
                    }
                }
            });

            // Auto-submit filters on change (optional)
            $('#status, #parent').change(function() {
                $('#filterForm').submit();
            });

            // Quick status toggle confirmation
            $('.btn-warning, .btn-success').on('click', function(e) {
                const currentForm = $(this).closest('form');
                const action = $(this).hasClass('btn-warning') ? 'nonaktifkan' : 'aktifkan';

                if (!confirm(`Apakah Anda yakin ingin ${action} kategori ini?`)) {
                    e.preventDefault();
                    return false;
                }
            });
        });
    </script>
@endpush
