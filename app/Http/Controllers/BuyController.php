<?php

namespace App\Http\Controllers;

use App\Buy;
use App\BuyDetail;
use App\Product;
use App\Supplier;
use Illuminate\Http\Request;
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
        return view('buy.index', compact('supplier'));
    }

    public function data()
    {
        $buy = Buy::orderBy('id', 'desc')->get();

        return datatables()
            ->of($buy)
            ->addIndexColumn()
            ->addColumn('total_item', function ($buy) {
                return format_uang($buy->total_item);
            })
            ->addColumn('total_harga', function ($buy) {
                return 'Rp. '. format_uang($buy->total_harga);
            })
            ->addColumn('bayar', function ($buy) {
                return 'Rp. '. format_uang($buy->bayar);
            })
            ->addColumn('tanggal', function ($buy) {
                return tanggal_indonesia($buy->created_at, false);
            })
            ->addColumn('supplier', function ($buy) {
                return $buy->supplier->nama_supplier;
            })
            ->addColumn('aksi', function ($buy) {
                return '
                <div class="btn-group">
                    <button onclick="showDetail(`'.route('buy.show', $buy->id).'`)" class="btn btn-xs btn-info btn-flat"><i class="fa fa-eye"></i></button>
                    <button onclick="deleteData(`'.route('buy.destroy', $buy->id).'`)" class="btn btn-xs btn-danger btn-flat"><i class="fa fa-trash"></i></button>
                </div>
                ';
            })
            ->rawColumns(['aksi'])
            ->make(true);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($buy)
    {
        $buys = new Buy();
        $buys->supplier_id  = $buy;
        $buys->total_item  = 0;
        $buys->total_harga = 0;
        $buys->bayar       = 0;
        $buys->save();
        session(['id' => $buys->id]);
        session(['supplier_id' => $buys->supplier_id]);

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
        $detail = BuyDetail::with('product')->where('id', $id)->get();

        return datatables()
            ->of($detail)
            ->addIndexColumn()
            ->addColumn('kode_produk', function ($detail) {
                return '<span class="label label-success">'. $detail->product->kode_produk .'</span>';
            })
            ->addColumn('nama_produk', function ($detail) {
                return $detail->product->nama_produk;
            })
            ->addColumn('harga_beli', function ($detail) {
                return 'Rp. '. format_uang($detail->harga_beli);
            })
            ->addColumn('jumlah', function ($detail) {
                return format_uang($detail->jumlah);
            })
            ->addColumn('subtotal', function ($detail) {
                return 'Rp. '. format_uang($detail->subtotal);
            })
            // ->rawColumns(['kode_produk'])
            ->make(true);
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
        $buy = Buy::find($id);
        $detail    = BuyDetail::where('id', $buy->id)->get();
        foreach ($detail as $item) {
            $product = Product::find($item->product_id);
            if ($product) {
                $product->stok -= $item->jumlah;
                $product->update();
            }
            $item->delete();
        }

        $buy->delete();
        return response(null, 204);
    }
}
