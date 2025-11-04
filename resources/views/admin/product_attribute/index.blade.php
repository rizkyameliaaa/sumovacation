@extends('admin.layouts.layout')

@section('admin_page_tittle', 'Daftar Product Attribute')

@section('admin_layout')
<div class="container">
    <h4 class="mb-4">Daftar Product Attribute</h4>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('admin.product_attribute.create') }}" class="btn btn-success mb-3">+ Tambah Baru</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Harga</th>
                <th>Foto</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($attributes as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>Rp {{ number_format($item->harga, 2, ',', '.') }}</td>
                    <td>
                        @if($item->foto)
                            @foreach($item->foto as $img)
                                <img src="{{ asset('storage/'.$img) }}" width="60" class="img-thumbnail me-1 mb-1">
                            @endforeach
                        @endif
                    </td>
                    <td>
                        <form action="{{ route('admin.product_attribute.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin hapus?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center">Belum ada data.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $attributes->links() }}
</div>
@endsection
