@extends('layouts.admin')

@section('title', 'Edit Kategori: ' . $category->name)

@section('content')
    <div class="container-fluid">
        <!-- Header dengan Action Buttons -->
        <div class="row mb-4">
            <div class="col-sm-6">
                <a href="{{ route('admin.categories.index') }}" class="btn btn-danger">
                    <i class="fas fa-arrow-left"></i> Kembali ke Daftar
                </a>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('admin.categories.show', $category->id) }}" class="btn btn-info">
                    <i class="fas fa-eye"></i> Lihat Detail
                </a>
                <button type="button" class="btn btn-outline-danger" data-toggle="modal" data-target="#deleteModal">
                    <i class="fas fa-trash"></i> Hapus
                </button>
            </div>
        </div>

        <!-- Main Content -->
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4 class="card-title mb-0">
                            <i class="fas fa-edit"></i> Edit Detail Kategori
                        </h4>
                    </div>
                    <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" enctype="multipart/form-data" id="categoryForm">
                        @csrf
                        @method('PUT')
                        <div class="card-body">
                            <!-- Nama Kategori -->
                            <div class="form-group">
                                <label for="name" class="font-weight-bold">
                                    <i class="fas fa-tag text-primary"></i> Nama Kategori <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror"
                                    id="name" name="name" value="{{ old('name', $category->name) }}"
                                    placeholder="Contoh: Pembersih Wajah, Pelembap, Serum, dll."
                                    required autofocus>
                                @error('name')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                                <small class="form-text text-muted">
                                    <i class="fas fa-info-circle"></i> Nama akan muncul di website dan harus unik.
                                </small>
                            </div>

                            <div class="row">
                                <!-- Parent Kategori -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="parent_id" class="font-weight-bold">
                                            <i class="fas fa-sitemap text-primary"></i> Kategori Induk
                                        </label>
                                        <select class="form-control @error('parent_id') is-invalid @enderror"
                                            id="parent_id" name="parent_id">
                                            <option value="">-- Pilih Kategori Induk (Opsional) --</option>
                                            @foreach ($parentCategories as $parent)
                                                <option value="{{ $parent->id }}"
                                                    {{ old('parent_id', $category->parent_id) == $parent->id ? 'selected' : '' }}
                                                    {{ $parent->id == $category->id ? 'disabled' : '' }}>
                                                    {{ $parent->name }}
                                                    @if($parent->products->count() > 0)
                                                        ({{ $parent->products->count() }} produk)
                                                    @endif
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('parent_id')
                                            <div class="invalid-feedback">
                                                <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                            </div>
                                        @enderror
                                        <small class="form-text text-muted">
                                            <i class="fas fa-info-circle"></i> Pilih kategori utama jika ini adalah sub-kategori.
                                        </small>
                                    </div>
                                </div>

                                <!-- Status Kategori -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="is_active" class="font-weight-bold">
                                            <i class="fas fa-power-off text-primary"></i> Status Kategori <span class="text-danger">*</span>
                                        </label>

                                        <select class="form-control @error('is_active') is-invalid @enderror"
                                                id="is_active" name="is_active" required>
                                            <option value="">-- Pilih Status --</option>
                                            <option value="1" {{ old('is_active', $category->is_active) == '1' ? 'selected' : '' }}>
                                                <i class="fas fa-check-circle text-success mr-1"></i> Aktif
                                            </option>
                                            <option value="0" {{ old('is_active', $category->is_active) == '0' ? 'selected' : '' }}>
                                                <i class="fas fa-times-circle text-danger mr-1"></i> Tidak Aktif
                                            </option>
                                        </select>

                                        @error('is_active')
                                            <div class="invalid-feedback">
                                                <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                            </div>
                                        @enderror

                                        <small class="form-text text-muted">
                                            <i class="fas fa-info-circle"></i> Kategori tidak aktif tidak akan ditampilkan di website.
                                        </small>

                                        <!-- Status Indicator -->
                                        <div class="mt-2 status-indicator" id="statusIndicator">
                                            <div class="d-flex align-items-center">
                                                <div class="status-badge mr-2" id="statusBadge">
                                                    @if($category->is_active)
                                                        <span class="badge badge-success badge-pill">
                                                            <i class="fas fa-check-circle mr-1"></i>Aktif
                                                        </span>
                                                    @else
                                                        <span class="badge badge-danger badge-pill">
                                                            <i class="fas fa-times-circle mr-1"></i>Tidak Aktif
                                                        </span>
                                                    @endif
                                                </div>
                                                <small class="text-muted" id="statusDescription">
                                                    @if($category->is_active)
                                                        Kategori ini aktif dan ditampilkan di website.
                                                    @else
                                                        Kategori ini tidak aktif dan tidak ditampilkan di website.
                                                    @endif
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Deskripsi Kategori -->
                            <div class="form-group">
                                <label for="description" class="font-weight-bold">
                                    <i class="fas fa-align-left text-primary"></i> Deskripsi Kategori
                                </label>
                                <textarea class="form-control @error('description') is-invalid @enderror"
                                    id="description" name="description" rows="4"
                                    placeholder="Deskripsikan kategori ini secara singkat...">{{ old('description', $category->description) }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                                <small class="form-text text-muted">
                                    <i class="fas fa-info-circle"></i> Deskripsi akan membantu pelanggan memahami kategori produk ini.
                                    <span id="charCount" class="float-right">{{ Str::length(old('description', $category->description)) }}/500 karakter</span>
                                </small>
                            </div>

                            <!-- Upload Gambar -->
                            <div class="form-group">
                                <label class="font-weight-bold">
                                    <i class="fas fa-image text-primary"></i> Gambar Kategori
                                </label>

                                <!-- Current Image Preview -->
                                @if ($category->image)
                                    <div class="current-image mb-3">
                                        <div class="card">
                                            <div class="card-body text-center">
                                                <img src="{{ asset('storage/' . $category->image) }}"
                                                     alt="{{ $category->name }}"
                                                     class="img-fluid rounded"
                                                     style="max-height: 200px;">
                                                <div class="mt-3">
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" class="custom-control-input"
                                                            id="remove_image" name="remove_image" value="1">
                                                        <label class="custom-control-label text-danger" for="remove_image">
                                                            <i class="fas fa-trash"></i> Hapus gambar saat ini
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <!-- Image Upload Area -->
                                <div class="image-upload-area mb-3">
                                    <div class="upload-placeholder text-center p-4 border rounded bg-light"
                                         id="uploadPlaceholder" style="{{ $category->image ? 'display: none;' : '' }}">
                                        <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-3"></i>
                                        <p class="mb-1">Klik untuk mengunggah gambar baru</p>
                                        <p class="small text-muted mb-0">Ukuran rekomendasi: 400x400px</p>
                                        <p class="small text-muted">Format: JPG, PNG, GIF, WEBP (Max: 2MB)</p>
                                    </div>
                                    <div class="image-preview mt-3" id="imagePreview" style="display: none;">
                                        <div class="card">
                                            <div class="card-body text-center">
                                                <img id="previewImage" src="" alt="Preview"
                                                     class="img-fluid rounded" style="max-height: 200px;">
                                                <div class="mt-3">
                                                    <button type="button" class="btn btn-sm btn-danger" id="removeImage">
                                                        <i class="fas fa-trash"></i> Hapus Gambar Baru
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Hidden File Input -->
                                <input type="file" class="form-control-file d-none @error('image') is-invalid @enderror"
                                    id="image" name="image" accept="image/*">

                                @error('image')
                                    <div class="invalid-feedback d-block">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror

                                <small class="form-text text-muted">
                                    <i class="fas fa-info-circle"></i> Kosongkan jika tidak ingin mengubah gambar.
                                </small>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="card-footer bg-light">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <button type="reset" class="btn btn-outline-secondary" id="resetBtn">
                                        <i class="fas fa-redo"></i> Reset Perubahan
                                    </button>
                                </div>
                                <div>
                                    <button type="submit" class="btn btn-primary px-4" id="submitBtn">
                                        <i class="fas fa-save"></i> Simpan Perubahan
                                    </button>
                                    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-danger">
                                        <i class="fas fa-times"></i> Batal
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Sidebar Information -->
            <div class="col-md-4">
                <!-- Category Info Card -->
                <div class="card mb-3">
                    <div class="card-header bg-info text-white">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-info-circle"></i> Informasi Kategori
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="list-group list-group-flush">
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="fas fa-hashtag text-muted mr-2"></i>
                                    <span>ID Kategori</span>
                                </div>
                                <span class="badge badge-secondary badge-pill">#{{ $category->id }}</span>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="fas fa-link text-muted mr-2"></i>
                                    <span>Slug</span>
                                </div>
                                <code class="bg-light p-1 rounded">{{ $category->slug }}</code>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="fas fa-calendar-plus text-muted mr-2"></i>
                                    <span>Dibuat</span>
                                </div>
                                <small>{{ $category->created_at->format('d/m/Y H:i') }}</small>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="fas fa-calendar-check text-muted mr-2"></i>
                                    <span>Diperbarui</span>
                                </div>
                                <small>{{ $category->updated_at->format('d/m/Y H:i') }}</small>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="fas fa-box text-muted mr-2"></i>
                                    <span>Total Produk</span>
                                </div>
                                <span class="badge badge-primary badge-pill">{{ $category->products->count() }}</span>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="fas fa-sitemap text-muted mr-2"></i>
                                    <span>Sub-Kategori</span>
                                </div>
                                <span class="badge badge-info badge-pill">{{ $category->children->count() }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sub-Categories Card -->
                @if ($category->children->count() > 0)
                <div class="card mb-3">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-sitemap"></i> Sub-Kategori
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="list-group list-group-flush">
                            @foreach ($category->children as $child)
                                <a href="{{ route('admin.categories.edit', $child->id) }}"
                                   class="list-group-item list-group-item-action">
                                    <div class="d-flex w-100 justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-1">{{ $child->name }}</h6>
                                            <small class="text-muted">
                                                {{ $child->products->count() }} produk
                                            </small>
                                        </div>
                                        <div>
                                            @if($child->is_active)
                                                <span class="badge badge-success badge-pill">Aktif</span>
                                            @else
                                                <span class="badge badge-danger badge-pill">Tidak Aktif</span>
                                            @endif
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif

                <!-- Quick Actions Card -->
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-bolt"></i> Aksi Cepat
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="{{ route('admin.products.create', ['category_id' => $category->id]) }}"
                               class="btn btn-outline-success">
                                <i class="fas fa-plus-circle"></i> Tambah Produk Baru
                            </a>
                            <a href="{{ route('admin.categories.show', $category->id) }}"
                               class="btn btn-outline-info">
                                <i class="fas fa-eye"></i> Lihat Detail Lengkap
                            </a>
                            <a href="{{ route('admin.categories.create') }}"
                               class="btn btn-outline-primary">
                                <i class="fas fa-plus"></i> Buat Kategori Baru
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="deleteModalLabel">
                        <i class="fas fa-exclamation-triangle"></i> Konfirmasi Penghapusan
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-danger">
                        <h5 class="alert-heading">PERINGATAN!</h5>
                        <p class="mb-3">Apakah Anda yakin ingin menghapus kategori <strong>"{{ $category->name }}"</strong>?</p>

                        @if ($category->products->count() > 0)
                            <div class="alert alert-warning mb-2">
                                <i class="fas fa-exclamation-circle"></i>
                                <strong>Perhatian:</strong> Kategori ini memiliki
                                <span class="badge badge-warning">{{ $category->products->count() }}</span> produk.
                                Menghapus kategori juga akan menghapus semua produk terkait!
                            </div>
                        @endif

                        @if ($category->children->count() > 0)
                            <div class="alert alert-warning mb-2">
                                <i class="fas fa-exclamation-circle"></i>
                                <strong>Perhatian:</strong> Kategori ini memiliki
                                <span class="badge badge-warning">{{ $category->children->count() }}</span> sub-kategori.
                                Mereka juga akan dihapus!
                            </div>
                        @endif

                        <div class="mt-3">
                            <p class="mb-0"><strong>Tindakan ini tidak dapat dibatalkan!</strong></p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times"></i> Batal
                    </button>
                    <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash"></i> Hapus Permanen
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        /* Custom Switch Styling */
        .custom-switch-lg .custom-control-label::before {
            width: 3rem;
            height: 1.5rem;
            border-radius: 0.75rem;
        }

        .custom-switch-lg .custom-control-label::after {
            width: calc(1.5rem - 4px);
            height: calc(1.5rem - 4px);
            border-radius: 0.75rem;
        }

        .custom-switch-lg .custom-control-input:checked ~ .custom-control-label::after {
            transform: translateX(1.5rem);
        }

        .custom-switch-lg .switch-text {
            position: relative;
            top: -2px;
        }

        .custom-switch-lg .switch-text .on {
            color: #28a745;
            font-weight: bold;
        }

        .custom-switch-lg .switch-text .off {
            color: #6c757d;
        }

        /* Upload Area Styling */
        .image-upload-area .upload-placeholder {
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .image-upload-area .upload-placeholder:hover {
            background-color: #f8f9fa;
            border-color: #007bff;
        }

        .image-upload-area .upload-placeholder i {
            transition: all 0.3s ease;
        }

        .image-upload-area .upload-placeholder:hover i {
            transform: translateY(-5px);
            color: #007bff;
        }

        /* Current Image Styling */
        .current-image .card {
            border: 2px solid #e9ecef;
        }

        .current-image .card:hover {
            border-color: #007bff;
        }

        /* Form Validation Styling */
        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }

        .is-invalid:focus {
            border-color: #dc3545;
            box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
        }

        /* Card Header Styling */
        .card-header h4, .card-header h5 {
            font-weight: 600;
        }

        /* List Group Item Styling */
        .list-group-item {
            border-left: none;
            border-right: none;
            transition: background-color 0.2s ease;
        }

        .list-group-item:hover {
            background-color: #f8f9fa;
        }

        .list-group-item-action:hover {
            background-color: #f8f9fa;
        }

        /* Breadcrumb Styling */
        .breadcrumb {
            border-radius: 0.25rem;
            margin-bottom: 0;
        }

        /* Button Spacing */
        .btn {
            margin-right: 5px;
            margin-bottom: 5px;
        }

        /* Badge Styling */
        .badge-pill {
            padding: 0.5em 0.8em;
        }

        /* Modal Styling */
        .modal-header.bg-danger {
            border-radius: 0;
        }

        /* Status Indicator */
        .status-indicator .status-badge .badge {
            font-size: 0.9rem;
            padding: 0.5em 1em;
            min-width: 80px;
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .custom-switch-lg .custom-control-label::before {
                width: 2.5rem;
                height: 1.25rem;
            }

            .custom-switch-lg .custom-control-label::after {
                width: calc(1.25rem - 4px);
                height: calc(1.25rem - 4px);
            }

            .custom-switch-lg .custom-control-input:checked ~ .custom-control-label::after {
                transform: translateX(1.25rem);
            }

            .d-grid.gap-2 {
                grid-gap: 0.5rem !important;
            }
        }
    </style>
@endpush

@push('scripts')
    <script>
        $(document).ready(function() {
            // Character counter for description
            $('#description').on('input', function() {
                const maxLength = 500;
                const currentLength = $(this).val().length;
                $('#charCount').text(`${currentLength}/${maxLength} karakter`);

                if (currentLength > maxLength) {
                    $('#charCount').addClass('text-danger');
                } else {
                    $('#charCount').removeClass('text-danger');
                }
            });

            // Status Select Change Handler
            function updateStatusIndicator() {
                const status = $('#is_active').val();
                const statusBadge = $('#statusBadge');
                const statusDescription = $('#statusDescription');

                if (status === '1') {
                    statusBadge.html('<span class="badge badge-success badge-pill">' +
                                   '<i class="fas fa-check-circle mr-1"></i>Aktif</span>');
                    statusDescription.text('Kategori ini akan ditampilkan di website dan dapat digunakan.');
                } else if (status === '0') {
                    statusBadge.html('<span class="badge badge-danger badge-pill">' +
                                   '<i class="fas fa-times-circle mr-1"></i>Tidak Aktif</span>');
                    statusDescription.text('Kategori ini tidak akan ditampilkan di website.');
                } else {
                    statusBadge.html('<span class="badge badge-secondary badge-pill">' +
                                   '<i class="fas fa-question-circle mr-1"></i>Belum Dipilih</span>');
                    statusDescription.text('Silakan pilih status kategori.');
                }
            }

            // Initialize and bind change event for status
            updateStatusIndicator();
            $('#is_active').change(updateStatusIndicator);

            // Image upload functionality
            $('#uploadPlaceholder').click(function() {
                $('#image').click();
            });

            $('#image').change(function() {
                if (this.files && this.files[0]) {
                    const file = this.files[0];

                    // Validate file size (2MB = 2 * 1024 * 1024 bytes)
                    const maxSize = 2 * 1024 * 1024;
                    if (file.size > maxSize) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Ukuran File Terlalu Besar',
                            text: 'Ukuran file maksimal 2MB. Silakan pilih file lain.',
                            confirmButtonColor: '#3085d6',
                        });
                        $(this).val('');
                        return;
                    }

                    // Validate file type
                    const validTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                    if (!validTypes.includes(file.type)) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Format File Tidak Didukung',
                            text: 'Gunakan format JPG, PNG, GIF, atau WEBP.',
                            confirmButtonColor: '#3085d6',
                        });
                        $(this).val('');
                        return;
                    }

                    // Preview image
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        $('#previewImage').attr('src', e.target.result);
                        $('#uploadPlaceholder').hide();
                        $('#imagePreview').show();
                    }
                    reader.readAsDataURL(file);

                    // Update file label
                    $('.custom-file-label').addClass("selected").html(file.name);
                }
            });

            // Remove new image
            $('#removeImage').click(function() {
                $('#image').val('');
                $('#previewImage').attr('src', '');
                $('#imagePreview').hide();
                $('#uploadPlaceholder').show();
                $('.custom-file-label').removeClass("selected").html('Choose image');
            });

            // Handle remove current image checkbox
            $('#remove_image').change(function() {
                if (this.checked) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Konfirmasi',
                        text: 'Gambar saat ini akan dihapus. Lanjutkan?',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Ya, Hapus',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (!result.isConfirmed) {
                            $(this).prop('checked', false);
                        } else {
                            $('#image').prop('disabled', true);
                        }
                    });
                } else {
                    $('#image').prop('disabled', false);
                }
            });

            // Form submission handler
            $('#categoryForm').submit(function(e) {
                const submitBtn = $('#submitBtn');
                const originalText = submitBtn.html();

                // Disable submit button and show loading
                submitBtn.prop('disabled', true).html(
                    '<i class="fas fa-spinner fa-spin"></i> Menyimpan...'
                );

                // Validate required fields
                const name = $('#name').val().trim();
                const status = $('#is_active').val();

                if (!name) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'warning',
                        title: 'Nama Kategori Kosong',
                        text: 'Nama kategori harus diisi!',
                        confirmButtonColor: '#3085d6',
                    });
                    submitBtn.prop('disabled', false).html(originalText);
                    $('#name').focus();
                    return false;
                }

                if (!status) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'warning',
                        title: 'Status Belum Dipilih',
                        text: 'Silakan pilih status kategori terlebih dahulu.',
                        confirmButtonColor: '#3085d6',
                    });
                    submitBtn.prop('disabled', false).html(originalText);
                    $('#is_active').focus();
                    return false;
                }

                // If all validations pass, allow form submission
                return true;
            });

            // Reset form with confirmation
            $('#resetBtn').click(function() {
                Swal.fire({
                    title: 'Reset Perubahan',
                    text: 'Apakah Anda yakin ingin mengembalikan semua perubahan ke nilai semula?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, Reset',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Reset form to original values
                        $('#name').val("{{ $category->name }}");
                        $('#parent_id').val("{{ $category->parent_id }}");
                        $('#description').val("{{ $category->description }}");
                        $('#is_active').val("{{ $category->is_active ? '1' : '0' }}");

                        // Reset image related fields
                        $('#image').val('');
                        $('#remove_image').prop('checked', false);
                        $('#previewImage').attr('src', '');
                        $('#imagePreview').hide();
                        $('#uploadPlaceholder').show();
                        $('.custom-file-label').removeClass("selected").html('Choose image');

                        // Enable image input if it was disabled
                        $('#image').prop('disabled', false);

                        // Update status indicator
                        updateStatusIndicator();

                        // Update character counter
                        $('#description').trigger('input');

                        // Remove validation errors
                        $('.invalid-feedback').remove();
                        $('.is-invalid').removeClass('is-invalid');

                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: 'Form telah direset ke nilai semula.',
                            timer: 1500,
                            showConfirmButton: false
                        });
                    }
                });
            });

            // Auto-select default status if not set
            if ($('#is_active').val() === '') {
                $('#is_active').val("{{ $category->is_active ? '1' : '0' }}");
                updateStatusIndicator();
            }

            // Focus on name field on page load
            $('#name').focus();

            // Prevent parent category from being selected as itself
            $('#parent_id option[value="{{ $category->id }}"]').prop('disabled', true);

            // Show file name in custom file input
            $('.custom-file-input').on('change', function() {
                let fileName = $(this).val().split('\\').pop();
                $(this).next('.custom-file-label').addClass("selected").html(fileName);
            });

            // Auto-submit prevention on enter in textarea
            $('#description').on('keydown', function(e) {
                if (e.key === 'Enter' && e.ctrlKey) {
                    return true;
                } else if (e.key === 'Enter') {
                    e.preventDefault();
                }
            });
        });
    </script>
@endpush
