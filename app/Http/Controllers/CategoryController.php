<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Facades\Validator;

class CategoryController extends Controller
{
    function addCategory(Request $request){
        // Validasi input
        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:categories,name',
            'description' => 'required'
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique' => 'Kategori dengan nama ini sudah ada.',
            'description.required' => 'Deskripsi wajib diisi.'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                            ->withErrors($validator)
                            ->withInput();
        }

        // Simpan data
        $category = new Category;
        $category->name = $request->name;
        $category->description = $request->description;
        $category->save();

        return redirect('categories')->with('success', 'Kategori berhasil ditambahkan!');
    }

    function showCategories(){
        $data = Category::all();
        return view('category', ['categories'=>$data]);
    }

    function removeCategory($id){
        $data = Category::find($id);
        $data->delete();
        return redirect('categories');
    }

    function showSavedData($id){
        $data = Category::find($id);
        return view('edit-category', ['data'=>$data]);
    }

    function editCategoryInfo(Request $request){
        $data = Category::find($request->id);

        // Cek apakah nama baru sama dengan kategori lain
        if (Category::where('name', $request->name)->where('id', '!=', $request->id)->exists()) {
            return redirect()->back()
                ->withErrors(['name' => 'Nama kategori sudah digunakan.'])
                ->withInput();
        }

        $data->name = $request->name;
        $data->description = $request->description;
        $data->save();

        return redirect('categories')->with('success', 'Kategori berhasil diperbarui!');
    }
}
