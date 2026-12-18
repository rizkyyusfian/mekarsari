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
        $this->authorize('access-permission');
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
        $data->save();

        return redirect()->route('suppliers.index')->with('status', 'Data Supplier Berhasil Ditambahkan');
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

        $supplier->save();

        return redirect()->route('suppliers.index')->with('status', 'Data Supplier Berhasil Diubah');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Supplier  $supplier
     * @return \Illuminate\Http\Response
     */
    public function destroy(Supplier $supplier)
    {
        try {
            $supplier->delete();
            return redirect()->route('suppliers.index')->with('status', 'Data Supplier Berhasil Dihapus');    
        } catch (\Throwable $th) {
            return redirect()->route('suppliers.index')->with('error', 'Data Supplier Tidak Dapat Dihapus. Data Tercatat Dalam Transaksi'); 
        }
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
