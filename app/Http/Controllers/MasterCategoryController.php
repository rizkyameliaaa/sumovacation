<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Contracts\Support\ValidatedData;
use Illuminate\Http\Request;

class MasterCategoryController extends Controller
{
    public function storecat(Request $request){
        $validate_data = $request->validate([
            'category_name'=>'unique:categories|max:100',
        ]);

        Category::create($validate_data);

        return redirect()->back()->with('success', 'Catgory Added Successfully');
    }

    public function showcat($id){
        $category_info = Category::find($id);
        return view('admin.category.edit', compact('category_info'));
    }

    public function updatecat(Request $request, $id){
        $category = Category::findOrFail($id);
        $validate_data = $request->validate([
            'category_name'=>'unique:categories|max:100',
        ]);

        $category->update($validate_data);

        return redirect()->back()->with('message', 'Kategori berhasil diupdate');
    }

    public function deletecat($id){
        Category::findOrFail($id)->delete();

        return redirect()->back()->with('message', 'Kategori berhasil dihapus');
    }
}
