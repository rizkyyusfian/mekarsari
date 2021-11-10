<?php

namespace App\Http\Controllers;

use App\Supplier;
use Illuminate\Http\Request;
use DB;

class SupplierController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('supplier.index',["data"=>Supplier::all()]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view("supplier.create");
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $data = new Supplier();

        //NAMA + ALAMAT
        $data->nama_supplier = $request->get('nama');
        $data->alamat_supplier = $request->get('alamat');
        $data->telepon_supplier = $request->get('telepon');

        //Foto
        $file=$request->file('foto');
        $imgFolder = 'data_mekarsari/image/supplier';
        $extension = $request->file('foto')->extension();
        $imgFile=time()."_".$request->get('nama').".".$extension;
        $file->move($imgFolder,$imgFile);
        $data->foto_supplier=$imgFile;
        $data->save();

        return redirect()->route('suppliers.index')->with('status', 'Data Supplier Berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Supplier  $supplier
     * @return \Illuminate\Http\Response
     */
    public function show(Supplier $supplier)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Supplier  $supplier
     * @return \Illuminate\Http\Response
     */
    public function edit(Supplier $supplier)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Supplier  $supplier
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Supplier $supplier)
    {
        $supplier->nama_supplier=$request->get('nama');
        $supplier->alamat_supplier=$request->get('alamat');
        $supplier->telepon_supplier=$request->get('telepon');

        //EDIT FOTO
        $file=$request->file('foto');
        $imgFolder = 'data_mekarsari/image/supplier';
        $extension = $request->file('foto')->extension();
        $imgFile=time()."_".$request->get('nama').".".$extension;
        $file->move($imgFolder,$imgFile);
        $supplier->foto_supplier=$imgFile;

        $supplier->save();

        return redirect()->route('suppliers.index')->with('status', 'Supplier Updated');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Supplier  $supplier
     * @return \Illuminate\Http\Response
     */
    public function destroy(Supplier $supplier)
    {
        //DELETE FOTO
        // $foto_supplier = DB::table('suppliers')->select('foto_supplier')->where('id', $supplier)->get();
        // unlink('data_mekarsari/image/supplier/'.$foto_supplier);
        $supplier->delete();
        return redirect()->route('suppliers.index')->with('status', 'Supplier Deleted');

        $msg = "Failed to delete data. Id used as Foreign Key";
        return redirect()->route('suppliers.index')->with('error', $msg);
    }

    public function EditForm(Request $request)
    {
        $id=$request->get("id");
        $data=Supplier::find($id);
        return response()->json(array(
            'status'=>'oke',
            'msg'=>view('supplier.EditForm',compact('data'))->render()),200);
    }
}
