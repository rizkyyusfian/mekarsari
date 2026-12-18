<?php

namespace App\Http\Controllers;

use App\Customer;
use Illuminate\Http\Request;
use DB;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $this->authorize('access-permission');
        return view('customer.index',["data"=>Customer::all()]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view("customer.create");
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $data = new Customer();

        //KODE MEMBER
        $customer = Customer::latest()->first() ?? new Customer();
        $kode_customer = (int) $customer->kode_customer +1;

        //NAMA + ALAMAT
        $data->kode_customer = tambah_nol_didepan($kode_customer, 5);
        $data->nama_customer = $request->get('nama');
        $data->alamat_customer = $request->get('alamat');
        $data->telepon_customer = $request->get('telepon');
        $data->save();

        return redirect()->route('customers.index')->with('status', 'Data Pelanggan Berhasil Ditambahkan');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Customer  $customer
     * @return \Illuminate\Http\Response
     */
    public function show(Customer $customer)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Customer  $customer
     * @return \Illuminate\Http\Response
     */
    public function edit(Customer $customer)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Customer  $customer
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Customer $customer)
    {
        $customer->nama_customer=$request->get('nama');
        $customer->alamat_customer=$request->get('alamat');
        $customer->telepon_customer=$request->get('telepon');

        $customer->save();

        return redirect()->route('customers.index')->with('status', 'Data Pelanggan Berhasil Diubah');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Customer  $customer
     * @return \Illuminate\Http\Response
     */
    public function destroy(Customer $customer)
    {
        try {
            $customer->delete();
            return redirect()->route('customers.index')->with('status', 'Data Pelanggan Berhasil Dihapus');
        } catch (\Throwable $th) {
            return redirect()->route('customers.index')->with('error', 'Data Pelanggan Tidak Dapat Dihapus. Data Tercatat Dalam Transaksi');
        }
    }

    public function EditForm(Request $request)
    {
        $id=$request->get("id");
        $data=Customer::find($id);
        return response()->json(array(
            'status'=>'oke',
            'msg'=>view('customer.EditForm',compact('data'))->render()),200);
    }
}
