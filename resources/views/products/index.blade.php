@extends('layouts.app')

@section('content')

{{-- SUMMARY --}}
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card card-soft p-3 bg-success text-white">
            <small>Total Produk</small>
            <h3 class="fw-bold">{{ $totalProduk }}</h3>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card card-soft p-3 bg-success text-white">
            <small>Total Stock</small>
            <h3 class="fw-bold">{{ $totalStock }}</h3>
        </div>
    </div>
</div>

{{-- HEADER --}}
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold">Daftar Produk</h4>
    <a href="{{ route('products.create') }}" class="btn btn-green">
        + Tambah Produk
    </a>
</div>

{{-- TABLE --}}
<div class="card card-soft">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-success">
                <tr>
                    <th>Nama</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stock</th>
                    <th width="180">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->category ?? '-' }}</td>
                        <td>Rp {{ number_format($product->price) }}</td>
                        <td>{{ $product->stock }}</td>
                        <td>
                            <a href="{{ route('products.edit', $product->id) }}"
                               class="btn btn-sm btn-warning">
                                Edit
                            </a>

                            <form action="{{ route('products.destroy', $product->id) }}"
                                  method="POST"
                                  class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger"
                                        onclick="return confirm('Hapus produk ini?')">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            Data produk belum ada
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
