@extends('admin.layouts.layout')
@section('admin_page_tittle')
    Manage Product Review Page - Admin Panel
@endsection
@section('admin_layout')
    <h3>Manage Product Review Page</h3>

    @foreach ($products as $product )
        <p>{{$product->product_name}}</p>
    @endforeach
@endsection
