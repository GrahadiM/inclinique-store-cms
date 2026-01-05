@extends('layouts.admin')

@section('title', 'Tambah Kategori Baru')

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
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#tipsModal">
                    <i class="fas fa-lightbulb"></i> Tips
                </button>
            </div>
        </div>

        <!-- Tips Modal -->
        <div class="modal fade" id="tipsModal" tabindex="-1" role="dialog" aria-labelledby="tipsModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="tipsModalLabel">
                            <i class="fas fa-lightbulb text-warning"></i> Tips Membuat Kategori Skincare
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card mb-3">
                                    <div class="card-header bg-info text-white">
                                        <h6 class="mb-0"><i class="fas fa-check-circle"></i> Praktik Terbaik</h6>
                                    </div>
                                    <div class="card-body">
                                        <ul class="mb-0">
                                            <li>Gunakan nama yang jelas dan deskriptif</li>
                                            <li>Jaga kategori tetap luas untuk skincare</li>
                                            <li>Pertimbangkan kategori berdasarkan jenis kulit</li>
                                            <li>Gunakan konvensi penamaan yang konsisten</li>
                                            <li>Hindari kategori yang tumpang tindih</li>
                                            <li>Gunakan gambar yang relevan dan berkualitas</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header bg-primary text-white">
                                        <h6 class="mb-0"><i class="fas fa-lightbulb"></i> Ide Kategori Skincare</h6>
                                    </div>
                                    <div class="card-body">
                                        <ul class="mb-0">
                                            <li><strong>Berdasarkan Jenis Produk:</strong> Pembersih, Toner, Pelembap, Serum, Tabir Surya</li>
                                            <li><strong>Berdasarkan Jenis Kulit:</strong> Kulit Berminyak, Kulit Kering, Kulit Sensitif</li>
                                            <li><strong>Berdasarkan Kebutuhan:</strong> Perawatan Jerawat, Anti-Aging, Pencerahan, Hidrasi</li>
                                            <li><strong>Berdasarkan Rutin:</strong> Pagi Hari, Malam Hari, Perawatan Mingguan</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4 class="card-title mb-0">
                            <i class="fas fa-edit"></i> Detail Kategori
                        </h4>
                    </div>
                    <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data" id="categoryForm">
                        @csrf
                        <div class="card-body">
                            <!-- Nama Kategori -->
                            <div class="form-group">
                                <label for="name" class="font-weight-bold">
                                    <i class="fas fa-tag text-primary"></i> Nama Kategori <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror"
                                    id="name" name="name" value="{{ old('name') }}"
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
                                                    {{ old('parent_id') == $parent->id ? 'selected' : '' }}>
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
                                            <option value="1" {{ old('is_active', 1) == '1' ? 'selected' : '' }}>
                                                <i class="fas fa-check-circle text-success mr-1"></i> Aktif
                                            </option>
                                            <option value="0" {{ old('is_active', 1) == '0' ? 'selected' : '' }}>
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
                                                    <span class="badge badge-success badge-pill">
                                                        <i class="fas fa-check-circle mr-1"></i>Aktif
                                                    </span>
                                                </div>
                                                <small class="text-muted" id="statusDescription">
                                                    Kategori ini akan ditampilkan di website dan dapat digunakan.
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
                                    placeholder="Deskripsikan kategori ini secara singkat...">{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                                <small class="form-text text-muted">
                                    <i class="fas fa-info-circle"></i> Deskripsi akan membantu pelanggan memahami kategori produk ini.
                                    <span id="charCount" class="float-right">0/500 karakter</span>
                                </small>
                            </div>

                            <!-- Upload Gambar -->
                            <div class="form-group">
                                <label class="font-weight-bold">
                                    <i class="fas fa-image text-primary"></i> Gambar Kategori
                                </label>

                                <!-- Image Preview Area -->
                                <div class="image-upload-area mb-3">
                                    <div class="upload-placeholder text-center p-4 border rounded bg-light"
                                         id="uploadPlaceholder">
                                        <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-3"></i>
                                        <p class="mb-1">Klik untuk mengunggah gambar</p>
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
                                                        <i class="fas fa-trash"></i> Hapus Gambar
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
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="card-footer bg-light">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <button type="reset" class="btn btn-outline-secondary" id="resetBtn">
                                        <i class="fas fa-redo"></i> Reset Form
                                    </button>
                                </div>
                                <div>
                                    <button type="submit" class="btn btn-primary px-4" id="submitBtn">
                                        <i class="fas fa-save"></i> Simpan Kategori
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
                <!-- Quick Stats Card -->
                <div class="card mb-3">
                    <div class="card-header bg-info text-white">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-chart-bar"></i> Statistik Singkat
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="list-group list-group-flush">
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="fas fa-folder text-primary mr-2"></i>
                                    <span>Total Kategori</span>
                                </div>
                                <span class="badge badge-primary badge-pill">{{ \App\Models\Category::count() }}</span>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="fas fa-layer-group text-success mr-2"></i>
                                    <span>Kategori Utama</span>
                                </div>
                                <span class="badge badge-success badge-pill">{{ \App\Models\Category::whereNull('parent_id')->count() }}</span>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="fas fa-sitemap text-warning mr-2"></i>
                                    <span>Sub-Kategori</span>
                                </div>
                                <span class="badge badge-warning badge-pill">{{ \App\Models\Category::whereNotNull('parent_id')->count() }}</span>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="fas fa-boxes text-info mr-2"></i>
                                    <span>Total Produk</span>
                                </div>
                                <span class="badge badge-info badge-pill">{{ \App\Models\Product::count() }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Validation Rules -->
                <div class="card mb-3">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-exclamation-triangle"></i> Aturan Validasi
                        </h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2">
                                <i class="fas fa-check-circle text-success mr-2"></i>
                                <small>Nama kategori harus unik dan tidak boleh kosong</small>
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-check-circle text-success mr-2"></i>
                                <small>Gambar maksimal 2MB dengan format yang didukung</small>
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-check-circle text-success mr-2"></i>
                                <small>Deskripsi maksimal 500 karakter</small>
                            </li>
                            <li>
                                <i class="fas fa-check-circle text-success mr-2"></i>
                                <small>Parent kategori harus valid jika dipilih</small>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Recent Categories -->
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-history"></i> Kategori Terbaru
                        </h5>
                    </div>
                    <div class="card-body">
                        @php
                            $recentCategories = \App\Models\Category::latest()->take(5)->get();
                        @endphp

                        @if($recentCategories->count() > 0)
                            <div class="list-group list-group-flush">
                                @foreach($recentCategories as $recent)
                                    <a href="{{ route('admin.categories.edit', $recent->id) }}"
                                       class="list-group-item list-group-item-action">
                                        <div class="d-flex w-100 justify-content-between">
                                            <h6 class="mb-1">{{ $recent->name }}</h6>
                                            <small>{{ $recent->created_at->diffForHumans() }}</small>
                                        </div>
                                        <p class="mb-1 small text-muted">
                                            {{ Str::limit($recent->description, 50) }}
                                        </p>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <small>
                                                @if($recent->parent)
                                                    <span class="badge badge-info">{{ $recent->parent->name }}</span>
                                                @else
                                                    <span class="badge badge-secondary">Kategori Utama</span>
                                                @endif
                                            </small>
                                            <small>
                                                <span class="badge badge-primary">{{ $recent->products->count() }} produk</span>
                                            </small>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-3">
                                <i class="fas fa-folder-open fa-2x text-muted mb-2"></i>
                                <p class="text-muted mb-0">Belum ada kategori</p>
                            </div>
                        @endif
                    </div>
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

            // Initialize character counter
            $('#description').trigger('input');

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
                        alert('Ukuran file terlalu besar! Maksimal 2MB.');
                        $(this).val('');
                        return;
                    }

                    // Validate file type
                    const validTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                    if (!validTypes.includes(file.type)) {
                        alert('Format file tidak didukung! Gunakan JPG, PNG, GIF, atau WEBP.');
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

            // Remove image
            $('#removeImage').click(function() {
                $('#image').val('');
                $('#previewImage').attr('src', '');
                $('#imagePreview').hide();
                $('#uploadPlaceholder').show();
                $('.custom-file-label').removeClass("selected").html('Choose image');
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
                if (!name) {
                    e.preventDefault();
                    alert('Nama kategori harus diisi!');
                    submitBtn.prop('disabled', false).html(originalText);
                    $('#name').focus();
                    return false;
                }

                // If all validations pass, allow form submission
                return true;
            });

            // Reset form
            $('#resetBtn').click(function() {
                if (confirm('Apakah Anda yakin ingin mereset form? Semua data yang belum disimpan akan hilang.')) {
                    $('#categoryForm')[0].reset();
                    $('#uploadPlaceholder').show();
                    $('#imagePreview').hide();
                    $('#description').trigger('input');
                    $('.custom-file-label').removeClass("selected").html('Choose image');
                    $('.invalid-feedback').remove();
                    $('.is-invalid').removeClass('is-invalid');
                }
            });

            // Auto-generate slug from name (optional)
            $('#name').on('blur', function() {
                // You can implement auto-slug generation here if needed
                // For now, we'll just notify the user
                if ($(this).val().trim()) {
                    const slugPreview = $(this).val()
                        .toLowerCase()
                        .replace(/[^\w\s]/gi, '')
                        .replace(/\s+/g, '-');

                    // Show slug preview in a tooltip or info box
                    console.log('Slug akan menjadi:', slugPreview);
                }
            });

            // Initialize tooltips
            $('[data-toggle="tooltip"]').tooltip();

            // Show file name in custom file input
            $('.custom-file-input').on('change', function() {
                let fileName = $(this).val().split('\\').pop();
                $(this).next('.custom-file-label').addClass("selected").html(fileName);
            });

            // Auto-submit prevention on enter in textarea
            $('#description').on('keydown', function(e) {
                if (e.key === 'Enter' && e.ctrlKey) {
                    // Allow Ctrl+Enter for new line
                    return true;
                } else if (e.key === 'Enter') {
                    // Prevent form submission on Enter
                    e.preventDefault();
                }
            });

            // Focus on name field on page load
            $('#name').focus();
        });
    </script>
@endpush
