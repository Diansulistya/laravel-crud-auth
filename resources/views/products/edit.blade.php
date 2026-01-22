@extends('layouts.app')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card card-soft p-4">

            <h5 class="fw-bold mb-3">Edit Produk</h5>

            <form action="{{ route('products.update', $product->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Produk</label>
                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ old('name', $product->name) }}">
                </div>

                <div class="mb-3">
    <label class="form-label">Kategori</label>
    <input type="text"
           name="category"
           class="form-control"
           value="{{ old('category', $product->category) }}">
</div>


                <div class="mb-3">
                    <label class="form-label">Harga</label>
                    <input type="number"
                           name="price"
                           class="form-control"
                           value="{{ old('price', $product->price) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Stock</label>
                    <input type="number"
                           name="stock"
                           class="form-control"
                           value="{{ old('stock', $product->stock) }}">
                </div>

                <div class="d-flex gap-2 mt-3">
                    <button class="btn btn-green">Update</button>
                    <a href="{{ route('products.index') }}" class="btn btn-secondary">
                        Batal
                    </a>
                </div>

            </form>

        </div>
    </div>
</div>

@endsection
