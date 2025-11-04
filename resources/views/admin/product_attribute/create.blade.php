@extends('admin.layouts.layout')

@section('admin_page_tittle', 'Tambah Data Product Attribute')

@section('admin_layout')
<div class="container">
    <h4 class="mb-4">Tambah Data Product Attribute</h4>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.product_attribute.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="4"></textarea>
        </div>

        <div class="mb-3">
            <label>Harga</label>
            <input type="number" name="harga" step="0.01" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Foto Produk (boleh lebih dari satu)</label>
            <input type="file" name="foto[]" class="form-control" multiple>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.product_attribute.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
