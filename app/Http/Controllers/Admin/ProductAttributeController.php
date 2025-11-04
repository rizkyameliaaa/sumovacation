<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductAttribute;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductAttributeController extends Controller
{
    public function index()
    {
        $attributes = ProductAttribute::latest()->paginate(10);
        return view('admin.product_attribute.index', compact('attributes'));
    }

    public function create()
    {
        return view('admin.product_attribute.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric',
            'foto.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $fotoPaths = [];
        if ($request->hasFile('foto')) {
            foreach ($request->file('foto') as $foto) {
                $path = $foto->store('uploads/product_attribute', 'public');
                $fotoPaths[] = $path;
            }
        }

        ProductAttribute::create([
            'nama' => $validated['nama'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'harga' => $validated['harga'],
            'foto' => $fotoPaths,
        ]);

        return redirect()->route('admin.product_attribute.index')->with('success', 'Data berhasil disimpan!');
    }

    public function destroy($id)
    {
        $attr = ProductAttribute::findOrFail($id);

        // hapus file foto
        if ($attr->foto) {
            foreach ($attr->foto as $path) {
                Storage::disk('public')->delete($path);
            }
        }

        $attr->delete();

        return back()->with('success', 'Data berhasil dihapus.');
    }
}
