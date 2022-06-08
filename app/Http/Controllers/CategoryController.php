<?php

namespace App\Http\Controllers;

use App\Category;
use Illuminate\Http\Request;
use DB;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $this->authorize('access-permission');
        return view('category.index',["data"=>Category::all()]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view("category.create");
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $data = new Category();

        //NAMA + ALAMAT
        $data->nama_kategori = $request->get('nama');

        //Foto
        $file=$request->file('foto');
        $imgFolder = 'data_mekarsari/image/category';
        $extension = $request->file('foto')->extension();
        $imgFile=time()."_".$request->get('nama').".".$extension;
        $file->move($imgFolder,$imgFile);
        $data->foto_kategori=$imgFile;
        $data->save();

        return redirect()->route('categories.index')->with('status', 'Data Kategori Berhasil Ditambahkan');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function show(Category $category)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function edit(Category $category)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Category $category)
    {
        $category->nama_kategori=$request->get('nama');

        //EDIT FOTO
        if($request->has($request->file('foto'))) {
            $file=$request->file('foto');
            $imgFolder = 'data_mekarsari/image/category';
            $extension = $request->file('foto')->extension();
            $imgFile=time()."_".$request->get('nama').".".$extension;
            $file->move($imgFolder,$imgFile);
            $category->foto_kategori=$imgFile;
        }
        $category->save();
        return redirect()->route('categories.index')->with('status', 'Data Kategori Berhasil Diubah');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function destroy(Category $category)
    {
        try {
            $category->delete();
            return redirect()->route('categories.index')->with('status', 'Data Kategori Berhasil Dihapus');
        } catch (\Throwable $th) {
            return redirect()->route('categories.index')->with('error', 'Data Kategori Tidak Dapat Dihapus. Hapus Data Produk Yang Bersangkutan');
        }
    }

    public function EditForm(Request $request)
    {
        $id=$request->get("id");
        $data=Category::find($id);
        return response()->json(array(
            'status'=>'oke',
            'msg'=>view('category.EditForm',compact('data'))->render()),200);
    }
}
