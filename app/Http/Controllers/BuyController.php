<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Buy;
use App\BuyDetail;
use App\Product;
use App\Supplier;
use DB;

class BuyController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $supplier = Supplier::orderBy('nama_supplier')->get();
        $buy = Buy::orderBy('id', 'desc')->get();
        return view('buy.index', compact('supplier', 'buy'));
    }

    // public function data()
    // {
    //     $pembelian = Buy::orderBy('id', 'desc')->get();

    //     return datatables()
    //         ->of($pembelian)
    //         ->addIndexColumn()
    //         ->addColumn('total_item', function ($pembelian) {
    //             return format_uang($pembelian->total_item);
    //         })
    //         ->addColumn('total_harga', function ($pembelian) {
    //             return 'Rp. '. format_uang($pembelian->total_harga);
    //         })
    //         ->addColumn('bayar', function ($pembelian) {
    //             return 'Rp. '. format_uang($pembelian->bayar);
    //         })
    //         ->addColumn('tanggal', function ($pembelian) {
    //             return tanggal_indonesia($pembelian->created_at, false);
    //         })
    //         ->addColumn('supplier', function ($pembelian) {
    //             return $pembelian->supplier->nama_supplier;
    //         })
    //         ->editColumn('diskon', function ($pembelian) {
    //             return $pembelian->diskon . '%';
    //         })
    //         ->addColumn('aksi', function ($pembelian) {
    //             return '
    //             <div class="btn-group">
    //                 <button onclick="showDetail(`'. route('pembelian.show', $pembelian->id) .'`)" class="btn btn-xs btn-info btn-flat"><i class="fa fa-eye"></i></button>
    //                 <button onclick="deleteData(`'. route('pembelian.destroy', $pembelian->id) .'`)" class="btn btn-xs btn-danger btn-flat"><i class="fa fa-trash"></i></button>
    //             </div>
    //             ';
    //         })
    //         ->rawColumns(['aksi'])
    //         ->make(true);
    // }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($id)
    {
        $buy = new Buy();
        $buy->supplier_id  = $id;
        $buy->total_item  = 0;
        $buy->total_harga = 0;
        $buy->diskon      = 0;
        $buy->bayar       = 0;
        $buy->save();
        
        session(['id' => $buy->id]);
        session(['supplier_id' => $buy->supplier_id]);

        // $value = session('id');
        // var_dump($value);
        
        return redirect()->route('buydetail.index');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $buy = Buy::findOrFail($request->buy_id);
        $buy->total_item = $request->total_item;
        $buy->total_harga = $request->total;
        $buy->diskon = $request->diskon;
        $buy->bayar = $request->bayar;
        $buy->update();

        $detail = BuyDetail::where('id', $buy->id)->get();
        foreach ($detail as $item) {
            $product = Product::find($item->product_id);
            $product->stok += $item->jumlah;
            $product->update();
        }
        return redirect()->route('buy.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Buy  $buy
     * @return \Illuminate\Http\Response
     */
    public function show(Buy $buy)
    {
        $detail = BuyDetail::with('product')->where('id', $buy)->get();
        // return view('buy.index', compact('detail'));
        // return datatables()
        //     ->of($detail)
        //     ->addIndexColumn()
        //     ->addColumn('kode_produk', function ($detail) {
        //         return '<span class="label label-success">'. $detail->product->kode_produk .'</span>';
        //     })
        //     ->addColumn('nama_produk', function ($detail) {
        //         return $detail->product->nama_produk;
        //     })
        //     ->addColumn('harga_beli', function ($detail) {
        //         return 'Rp. '. format_uang($detail->harga_beli);
        //     })
        //     ->addColumn('jumlah', function ($detail) {
        //         return format_uang($detail->jumlah);
        //     })
        //     ->addColumn('subtotal', function ($detail) {
        //         return 'Rp. '. format_uang($detail->subtotal);
        //     })
        //     ->rawColumns(['kode_produk'])
        //     ->make(true);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Buy  $buy
     * @return \Illuminate\Http\Response
     */
    public function edit(Buy $buy)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Buy  $buy
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Buy $buy)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Buy  $buy
     * @return \Illuminate\Http\Response
     */
    public function destroy(Buy $buy)
    {
        $buys = Buy::find($buy);
        $detail = BuyDetail::where('id', $buys->id)->get();
        foreach ($detail as $item) {
            $product = Product::find($item->product_id);
            if ($product) {
                $product->stok -= $item->jumlah;
                $product->update();
            }
            $item->delete();
        }

        $buys->delete();
        return redirect()->route('buy.index')->with('status', 'Data Deleted');
        // return response(null, 204);
    }

    //Modal
    public function showProducts()
    {
        $detail = BuyDetail::with('product')->where('id', $_POST['id'])->get();
        
        $prod=Product::find($_POST['id']);
        // $nama=$prod->nama_kategori;
        $data=$prod->product;
        
        return response()->json(array(
            'status'=>'oke',
            'msg'=>view('buy.detail',compact('detail','data'))->render()),200);
    }
}
