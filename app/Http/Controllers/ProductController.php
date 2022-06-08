<?php

namespace App\Http\Controllers;

use App\Product;
use App\Supplier;
use App\Category;
use Illuminate\Http\Request;
use DB;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $this->authorize('access-permission');
        $data=Product::all();
        $cat=Category::all();
        // $sup=Supplier::all();
        
        return view('product.index',compact("data", "cat"));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $cat=Category::all();
        // $sup=Supplier::all();
        return view("product.create", compact('cat'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $data = new Product();

        //KODE PRODUK
        $produk = Product::latest()->first() ?? new Product();
        $kode = 'P'.tambah_nol_didepan((int)$produk->id +1, 6);

        //NAMA + ALAMAT + STOK
        $data->kode_produk = $kode;
        $data->nama_produk = $request->get('nama');
        $data->harga_produk_beli = $request->get('hargabeli');
        $data->harga_produk_jual = $request->get('hargajual');
        $data->diskon_produk=$request->get('diskon');
        $data->stok_produk = $request->get('stok');
        $data->category_id = $request->get('category_id');
        // $data->supplier_id = $request->get('supplier_id');

        //Foto
        $file=$request->file('foto');
        $imgFolder = 'data_mekarsari/image/product';
        $extension = $request->file('foto')->extension();
        $imgFile=time()."_".$request->get('nama').".".$extension;
        $file->move($imgFolder,$imgFile);
        $data->foto_produk=$imgFile;
    
        $data->save();

        return redirect()->route('products.index')->with('status', 'Data Produk Berhasil Ditambahkan');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Product  $product
     * @return \Illuminate\Http\Response
     */
    public function show(Product $product)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Product  $product
     * @return \Illuminate\Http\Response
     */
    public function edit(Product $product)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Product  $product
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Product $product)
    {
         // dd($request);
         $product->nama_produk=$request->get('nama');
         $product->harga_produk_beli=$request->get('hargabeli');
         $product->harga_produk_jual=$request->get('hargajual');
         $product->diskon_produk=$request->get('diskon');
         $product->stok_produk=$request->get('stok');
         $product->category_id = $request->get('category_id');
        //  $product->supplier_id = $request->get('supplier_id');
 
        //EDIT FOTO
        $file=$request->file('foto');
        if(isset($file)) {
            $imgFolder = 'data_mekarsari/image/product';
            $extension = $request->file('foto')->extension();
            $imgFile=time()."_".$request->get('nama').".".$extension;
            $file->move($imgFolder,$imgFile);
            $product->foto_produk=$imgFile;
        }
        $product->save();
 
         return redirect()->route('products.index')->with('status', 'Data Produk Berhasil Diubah');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Product  $product
     * @return \Illuminate\Http\Response
     */
    public function destroy(Product $product)
    {
        try {
            $product->delete();
            return redirect()->route('products.index')->with('status', 'Data Produk Berhasil Dihapus');
        } catch (\Throwable $th) {
            return redirect()->route('products.index')->with('error', 'Data Produk Tidak Dapat Dihapus. Data Tercatat Dalam Transaksi');
        }
    }

    public function EditForm(Request $request)
    {
        $id=$request->get("id");
        $data=Product::find($id);
        $cat=Category::all();
        return response()->json(array(
            'status'=>'oke',
            'msg'=>view('product.EditForm',compact('data','cat'))->render()),200);
    }

    public function deleteSelected(Request $request)
    {
        foreach ($request->product_id as $id) {
            $produk = Product::find($id);
            $produk->delete();
        }

        return response(null, 204);
    }
}
