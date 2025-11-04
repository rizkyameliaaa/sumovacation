@extends('admin.layouts.layout')
@section('admin_page_tittle')
    Edit Product
@endsection
@section('admin_layout')
    <div class="row">
        <div class="col-12">
            <div class="card">
				<div class="card-header">
					<h5 class="card-title mb-0">Edit Product</h5>
				</div>
				<div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-warning alert-dismissible fade show">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(session('message'))
                   <div class="alert alert-success alert-dismissible fade show">
                        {{ session('message') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                   </div> 
                @endif

				    <form action="{{route('update.product', $product_info->id)}}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <label for="product_name" class="fw-bold mb-2">Nama Produk</label>
                        <input type="text" class="form-control mb-2" name="product_name" value="{{old('product_name', $product_info->product_name)}}">

                        <label for="description" class="fw-bold mb-2">Deskripsi Produk</label>
                        <textarea name="description" class="form-control mb-2" id="description" cols="30" rows="10">{{old('description', $product_info->description)}}</textarea>
                        
                        <label for="sku" class="fw-bold mb-2">SKU</label>
                        <input type="text" class="form-control mb-2" name="sku" value="{{old('sku', $product_info->sku)}}">

                        <label for="category_id" class="fw-bold mb-2">Kategori</label>
                        <select name="category_id" class="form-control mb-2">
                            <option value="">Pilih Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{$category->id}}" {{$product_info->category_id == $category->id ? 'selected' : ''}}>
                                    {{$category->category_name}}
                                </option>
                            @endforeach
                        </select>

                        <label for="price" class="fw-bold mb-2">Harga</label>
                        <input type="number" class="form-control mb-2" name="price" value="{{old('price', $product_info->price)}}">

                        <label for="seat_quantity" class="fw-bold mb-2">Jumlah Seat yang Tersedia</label>
                        <input type="number" class="form-control mb-2" name="seat_quantity" value="{{old('seat_quantity', $product_info->seat_quantity)}}">

                        <label for="slug" class="fw-bold mb-2">Slug</label>
                        <input type="text" class="form-control mb-2" name="slug" value="{{old('slug', $product_info->slug)}}">

                        <label for="meta_title" class="fw-bold mb-2">Meta Title</label>
                        <input type="text" class="form-control mb-2" name="meta_title" value="{{old('meta_title', $product_info->meta_title)}}">

                        <label for="meta_description" class="fw-bold mb-2">Meta Description</label>
                        <input type="text" class="form-control mb-2" name="meta_description" value="{{old('meta_description', $product_info->meta_description)}}">

                        <!-- Existing Images -->
                        <label class="fw-bold mb-2">Gambar Saat Ini</label>
                        <div class="row mb-3">
                            @php
                                $allImages = $product_info->getAllImages();
                            @endphp
                            
                            @if(count($allImages) > 0)
                                @foreach($allImages as $index => $image)
                                    <div class="col-md-3 mb-3">
                                        <div class="card">
                                            <img src="{{asset('./' . $image['path'])}}" class="card-img-top" alt="Product Image" style="height: 200px; object-fit: cover;">
                                            <div class="card-body text-center">
                                                @if($image['is_primary'])
                                                    <span class="badge bg-success mb-2">Primary Image</span>
                                                @else
                                                    <span class="badge bg-secondary mb-2">Additional Image {{ $index }}</span>
                                                @endif
                                                <button type="button" class="btn btn-sm btn-danger" onclick="deleteImageByIndex({{ $index }})">
                                                    <i class="fas fa-trash"></i> Hapus
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="col-12">
                                    <div class="alert alert-info">
                                        <i class="fas fa-info-circle"></i> Belum ada gambar. Silakan upload gambar baru.
                                    </div>  
                                </div>
                            @endif
                        </div>

                        <!-- Upload New Images -->
                        <label for="images" class="fw-bold mb-2">Upload Gambar Baru (Opsional)</label>
                        <input type="file" class="form-control mb-2" name="images[]" multiple accept="image/*">
                        <small class="text-muted">Bisa upload multiple gambar sekaligus. Gambar pertama akan menjadi primary image jika belum ada.</small>

                        <button type="submit" class="btn btn-primary w-100 mt-3">Update Product</button>
                    </form>
				</div>
			</div>
        </div>
    </div>

    <script>
        function deleteImageByIndex(index) {
            if(confirm('Yakin ingin menghapus gambar ini?')) {
                // Kirim request ke server untuk hapus gambar
                fetch(`/admin/product/image/delete-by-index/{{ $product_info->id }}/${index}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if(data.success) {
                        alert('Gambar berhasil dihapus');
                        location.reload();
                    } else {
                        alert('Gagal menghapus gambar: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan');
                });
            }
        }
    </script>

@endsection