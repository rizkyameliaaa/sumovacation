@extends('admin.layouts.layout')
@section('admin_page_tittle')
    Manage Product Page - Admin Panel
@endsection
@section('admin_layout')
    <div class="row">
        <div class="col-12">
            <div class="card">
				<div class="card-header">
					<h5 class="card-title mb-0">Paket Wisata yang tersedia</h5>
				</div>

                @if(session('message'))
                   <div class="alert alert-success my-2">
                        {{ session('message') }}
                   </div> 
                @endif

				<div class="card-body">
				    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Nama Paket</th>
                                    <th>Jumlah Kuota</th>
                                    <th>Harga</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($products as $product)
                                    <tr>
                                        <td>{{$product->id}}</td>
                                        <td>{{$product->product_name}}</td>
                                        <td>{{$product->seat_quantity}}</td>
                                        <td>{{$product->price}}</td>
                                        <td><a href="{{route('show.product', $product->id)}}" class="btn btn-info">Edit</a>
                                        <form action="{{route('delete.product', $product->id)}}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <input type="submit" value="Delete" class="btn btn-danger">
                                        </form>
                                        </td>
                                    </tr>
                                @endforeach
                                
                            </tbody>
                        </table>
                    </div>
				</div>
			</div>
        </div>

    </div>
@endsection
