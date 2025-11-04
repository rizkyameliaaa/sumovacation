@extends('admin.layouts.layout')
@section('admin_page_tittle')
    Add Product
@endsection
@section('admin_layout')
    <div class="row">
        <div class="col-12">
            <div class="card">
				<div class="card-header">
					<h5 class="card-title mb-0">Tambahkan Produk</h5>
				</div>
				<div class="card-body">
                @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                        <strong>Error!</strong> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div> 
                @endif

                @if(session('message'))
                <div class="alert alert-success alert-dismissible fade show">
                        <strong>Berhasil!</strong> {{ session('message') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div> 
                @endif

                @if ($errors->any())
                    <div class="alert alert-warning alert-dismissible fade show">
                        <strong>Perhatian!</strong>
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

				    <form action="{{route('product.store')}}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <label for="product_name" class="fw-bold mb-2">Masukkan nama produk</label>
                        <input type="text" class="form-control mb-2" name= "product_name" placeholder="Input">

                        <label for="description" class="fw-bold mb-2">Deskripsi Produk</label>
                        <textarea name="description" class="form-control mb-2" id="description" cols="30" rows="10"></textarea>
                        
                        <label for="images" class="fw-bold mb-2">Upload Gambar</label>
                        <input type="file" class="form-control mb-2" name= "images[]" multiple>
                        
                        <label for="sku" class="fw-bold mb-2">SKU</label>
                        <input type="text" class="form-control mb-2" name= "sku" placeholder="JTM001">

                        <livewire:category-subcategory/>

                        <label for="price" class="fw-bold mb-2">Harga</label>
                        <input type="number" class="form-control mb-2" name= "price">

                        <label for="seat_quantity" class="fw-bold mb-2">Jumlah seat yang tersedia</label>
                        <input type="number" class="form-control mb-2" name= "seat_quantity">

                        <label for="slug" class="fw-bold mb-2">Slug</label>
                        <input type="text" class="form-control mb-2" name= "slug">

                        <label for="meta_title" class="fw-bold mb-2">Meta Title</label>
                        <input type="text" class="form-control mb-2" name= "meta_title">

                        <label for="meta_description" class="fw-bold mb-2">Meta Description</label>
                        <input type="text" class="form-control mb-2" name= "meta_description">

                        <button type="submit" class="btn btn-primary w-100 mt-2">Tambah</button>
                    </form>
				</div>
			</div>
        </div>

    </div>
    
@endsection
