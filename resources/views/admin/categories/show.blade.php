@extends('layouts.admin')

@section('title', 'Detail Kategori: ' . $category->name)

@section('content')
    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-sm-6">
                <h1 class="m-0">Detail Kategori: {{ $category->name }}</h1>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali ke Daftar
                </a>
                <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-primary">
                    <i class="fas fa-edit"></i> Edit
                </a>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Informasi Kategori</h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                @if ($category->image)
                                    <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}"
                                        class="img-fluid rounded" style="max-height: 300px; object-fit: cover;">
                                @else
                                    <div class="bg-light d-flex align-items-center justify-content-center rounded"
                                        style="height: 300px;">
                                        <i class="fas fa-folder text-muted fa-5x"></i>
                                    </div>
                                @endif
                            </div>

                            <div class="col-md-8">
                                <dl class="row">
                                    <dt class="col-sm-4">Nama Kategori:</dt>
                                    <dd class="col-sm-8">
                                        <strong>{{ $category->name }}</strong>
                                        @if ($category->is_featured)
                                            <span class="badge badge-info ml-2">Featured</span>
                                        @endif
                                    </dd>

                                    <dt class="col-sm-4">Slug:</dt>
                                    <dd class="col-sm-8"><code>{{ $category->slug }}</code></dd>

                                    <dt class="col-sm-4">Parent Kategori:</dt>
                                    <dd class="col-sm-8">
                                        @if ($category->parent)
                                            <span class="badge badge-info">{{ $category->parent->name }}</span>
                                        @else
                                            <span class="badge badge-secondary">Kategori Utama</span>
                                        @endif
                                    </dd>

                                    <dt class="col-sm-4">Status:</dt>
                                    <dd class="col-sm-8">
                                        @if ($category->is_active)
                                            <span class="badge badge-success">Aktif</span>
                                        @else
                                            <span class="badge badge-danger">Tidak Aktif</span>
                                        @endif
                                    </dd>

                                    <dt class="col-sm-4">Dibuat Pada:</dt>
                                    <dd class="col-sm-8">{{ $category->created_at->format('d F Y, H:i') }}</dd>

                                    <dt class="col-sm-4">Diperbarui Pada:</dt>
                                    <dd class="col-sm-8">{{ $category->updated_at->format('d F Y, H:i') }}</dd>

                                    @if ($category->description)
                                        <dt class="col-sm-4">Deskripsi:</dt>
                                        <dd class="col-sm-8">{{ $category->description }}</dd>
                                    @endif
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Statistics Card -->
                <div class="card mt-3">
                    <div class="card-header">
                        <h3 class="card-title">Statistik Kategori</h3>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-md-4">
                                <div class="info-box bg-info">
                                    <span class="info-box-icon"><i class="fas fa-box"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Total Produk</span>
                                        <span class="info-box-number">{{ $category->products->count() }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="info-box bg-success">
                                    <span class="info-box-icon"><i class="fas fa-sitemap"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Sub-Kategori</span>
                                        <span class="info-box-number">{{ $category->children->count() }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="info-box {{ $category->is_active ? 'bg-warning' : 'bg-danger' }}">
                                    <span class="info-box-icon"><i class="fas fa-power-off"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Status</span>
                                        <span
                                            class="info-box-number">{{ $category->is_active ? 'Aktif' : 'Tidak Aktif' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Products Card -->
                @if ($category->products->count() > 0)
                    <div class="card mt-3">
                        <div class="card-header">
                            <h3 class="card-title">Produk Terbaru dalam Kategori Ini</h3>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Produk</th>
                                            <th>SKU</th>
                                            <th>Harga</th>
                                            <th>Stok</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($category->products as $product)
                                            <tr>
                                                <td>
                                                    <a href="{{ route('admin.products.show', $product->id) }}">
                                                        {{ $product->name }}
                                                    </a>
                                                    <br>
                                                    <small class="text-muted">{{ $product->brand }}</small>
                                                </td>
                                                <td><code>{{ $product->sku }}</code></td>
                                                <td>
                                                    @if ($product->discount_price)
                                                        <span class="text-danger font-weight-bold">
                                                            Rp {{ number_format($product->discount_price, 0, ',', '.') }}
                                                        </span>
                                                        <br>
                                                        <small class="text-muted text-decoration-line-through">
                                                            Rp {{ number_format($product->price, 0, ',', '.') }}
                                                        </small>
                                                    @else
                                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($product->stock == 0)
                                                        <span class="badge badge-danger">Habis</span>
                                                    @elseif($product->stock < 10)
                                                        <span class="badge badge-warning">{{ $product->stock }}</span>
                                                    @else
                                                        <span class="badge badge-success">{{ $product->stock }}</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($product->is_active)
                                                        <span class="badge badge-success">Aktif</span>
                                                    @else
                                                        <span class="badge badge-danger">Tidak Aktif</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            @if ($category->products->count() > 10)
                                <div class="text-center mt-3">
                                    <a href="{{ route('admin.products.index', ['category' => $category->id]) }}"
                                        class="btn btn-outline-primary">
                                        Lihat Semua {{ $category->products->count() }} Produk
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- Sub-Categories Card -->
                @if ($category->children->count() > 0)
                    <div class="card mt-3">
                        <div class="card-header">
                            <h3 class="card-title">Sub-Kategori</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                @foreach ($category->children as $child)
                                    <div class="col-md-6 mb-3">
                                        <div class="card card-outline card-info">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <h5 class="card-title mb-1">{{ $child->name }}</h5>
                                                        <p class="card-text small text-muted mb-1">
                                                            {{ $child->products->count() }} produk
                                                        </p>
                                                        <span
                                                            class="badge {{ $child->is_active ? 'badge-success' : 'badge-danger' }}">
                                                            {{ $child->is_active ? 'Aktif' : 'Tidak Aktif' }}
                                                        </span>
                                                    </div>
                                                    <div>
                                                        <a href="{{ route('admin.categories.show', $child->id) }}"
                                                            class="btn btn-sm btn-info" title="Lihat">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                        <a href="{{ route('admin.categories.edit', $child->id) }}"
                                                            class="btn btn-sm btn-primary" title="Edit">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <div class="col-md-4">
                <!-- Actions Card -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Aksi</h3>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="{{ route('admin.products.create', ['category_id' => $category->id]) }}"
                                class="btn btn-success btn-block">
                                <i class="fas fa-plus"></i> Tambah Produk Baru
                            </a>

                            <a href="{{ route('admin.categories.edit', $category->id) }}"
                                class="btn btn-primary btn-block">
                                <i class="fas fa-edit"></i> Edit Kategori
                            </a>

                            <form action="{{ route('admin.categories.toggle-status', $category->id) }}" method="POST"
                                class="d-grid">
                                @csrf
                                <button type="submit"
                                    class="btn btn-{{ $category->is_active ? 'warning' : 'success' }} btn-block">
                                    <i class="fas fa-power-off"></i>
                                    {{ $category->is_active ? 'Nonaktifkan' : 'Aktifkan' }} Kategori
                                </button>
                            </form>

                            <button type="button" class="btn btn-danger btn-block" data-toggle="modal"
                                data-target="#deleteModal">
                                <i class="fas fa-trash"></i> Hapus Kategori
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Category Hierarchy Card -->
                <div class="card mt-3">
                    <div class="card-header">
                        <h3 class="card-title">Struktur Kategori</h3>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled">
                            @if ($category->parent)
                                <li>
                                    <i class="fas fa-arrow-up text-success"></i>
                                    <strong>Parent:</strong>
                                    <a href="{{ route('admin.categories.show', $category->parent_id) }}">
                                        {{ $category->parent->name }}
                                    </a>
                                </li>
                            @endif

                            @if ($category->children->count() > 0)
                                <li class="mt-2">
                                    <i class="fas fa-arrow-down text-info"></i>
                                    <strong>Sub-Kategori ({{ $category->children->count() }}):</strong>
                                    <ul class="pl-3 mt-1">
                                        @foreach ($category->children as $child)
                                            <li>
                                                <a href="{{ route('admin.categories.show', $child->id) }}">
                                                    {{ $child->name }}
                                                </a>
                                                <small class="text-muted">({{ $child->products->count() }} produk)</small>
                                            </li>
                                        @endforeach
                                    </ul>
                                </li>
                            @endif

                            <li class="mt-2">
                                <i class="fas fa-boxes text-primary"></i>
                                <strong>Total Produk:</strong>
                                <span class="badge badge-primary">{{ $category->products->count() }}</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Quick Info Card -->
                <div class="card mt-3">
                    <div class="card-header">
                        <h3 class="card-title">Informasi Cepat</h3>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled">
                            <li><i class="fas fa-hashtag text-muted mr-2"></i> ID: <strong>#{{ $category->id }}</strong>
                            </li>
                            <li><i class="fas fa-calendar text-muted mr-2"></i> Dibuat:
                                {{ $category->created_at->format('d/m/Y') }}</li>
                            <li><i class="fas fa-sync text-muted mr-2"></i> Diperbarui:
                                {{ $category->updated_at->diffForHumans() }}</li>
                            <li><i class="fas fa-link text-muted mr-2"></i> URL:
                                <small><code>/category/{{ $category->slug }}</code></small>
                            </li>
                        </ul>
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
                    <h5 class="modal-title" id="deleteModalLabel">Konfirmasi Hapus</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-danger">
                        <h5><i class="fas fa-exclamation-triangle"></i> Peringatan!</h5>
                        <p>Apakah Anda yakin ingin menghapus kategori "{{ $category->name }}"?</p>

                        @if ($category->products->count() > 0)
                            <div class="alert alert-warning mt-2">
                                <strong>Perhatian:</strong> Kategori ini memiliki {{ $category->products->count() }}
                                produk.
                                Menghapus kategori juga akan menghapus semua produk terkait!
                            </div>
                        @endif

                        @if ($category->children->count() > 0)
                            <div class="alert alert-warning mt-2">
                                <strong>Perhatian:</strong> Kategori ini memiliki {{ $category->children->count() }}
                                sub-kategori.
                                Mereka juga akan dihapus!
                            </div>
                        @endif

                        <p class="mt-2"><strong>Tindakan ini tidak dapat dibatalkan!</strong></p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST"
                        class="d-inline">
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
        .info-box {
            min-height: 90px;
            margin-bottom: 0;
        }

        .info-box .info-box-icon {
            width: 70px;
            font-size: 1.5rem;
        }

        .info-box .info-box-content {
            padding: 10px;
        }

        .card-outline {
            border-top: 3px solid;
        }
    </style>
@endpush
