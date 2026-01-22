@extends('layouts.app')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card card-soft p-4">

            <form action="{{ route('products.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" name="name" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="category" class="form-select">
                        <option value="">-- Pilih Kategori --</option>
                        <option value="Skincare">Skincare</option>
                        <option value="Makeup">Makeup</option>
                        <option value="Bodycare">Bodycare</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga</label>
                    <input type="number" name="price" class="form-control">
                </div>

                <div class="mb-3">
    <label class="form-label">Kategori</label>
    <input type="text"
           name="category"
           class="form-control"
           placeholder="Contoh: Skincare, Elektronik, Makanan">
</div>

                <div class="d-flex gap-2 mt-3">
                    <button class="btn btn-green">Simpan</button>
                    <a href="{{ route('products.index') }}" class="btn btn-secondary">
                        Batal
                    </a>
                </div>

            </form>

        </div>
    </div>
</div>

@endsection
