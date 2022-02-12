<?php

namespace App\Http\Controllers;

use App\BuyDetail;
use App\Buy;
use App\Product;
use App\Supplier;
use Illuminate\Http\Request;

class BuyDetailController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $buy_id = session('id');
        $product = Product::orderBy('nama_produk')->get();
        $supplier = Supplier::find(session('supplier_id'));
        $diskon = Buy::find($buy_id)->diskon ?? 0;

        if (! $supplier) {
            abort(404);
        }

        return view('buydetail.index', compact('buy_id', 'product', 'supplier', 'diskon'));
    }

    public function data($buy_id)
    {
        $detail = BuyDetail::with('product')
            ->where('buy_id', $buy_id)
            ->get();
        $data = array();
        $total = 0;
        $total_item = 0;

        foreach ($detail as $item) {
            $row = array();
            $row['kode_produk'] = '<span class="label label-success">'. $item->product['kode_produk'] .'</span';
            $row['nama_produk'] = $item->product['nama_produk'];
            $row['harga_beli']  = 'Rp. '. format_uang($item->harga_beli);
            $row['jumlah']      = '<input type="number" class="form-control input-sm quantity" data-id="'. $item->id .'" value="'. $item->jumlah .'">';
            $row['subtotal']    = 'Rp. '. format_uang($item->subtotal);
            $row['aksi']        = '<div class="btn-group">
                                    <button onclick="deleteData(`'. route('buydetail.destroy', $item->id) .'`)" class="btn btn-xs btn-danger btn-flat"><i class="fa fa-trash"></i></button>
                                </div>';
            $data[] = $row;

            $total += $item->harga_beli * $item->jumlah;
            $total_item += $item->jumlah;
        }
        $data[] = [
            'kode_produk' => '
                <div class="total hide">'. $total .'</div>
                <div class="total_item hide">'. $total_item .'</div>',
            'nama_produk' => '',
            'harga_beli'  => '',
            'jumlah'      => '',
            'subtotal'    => '',
            'aksi'        => '',
        ];

        return datatables()
            ->of($data)
            ->addIndexColumn()
            ->rawColumns(['aksi', 'kode_produk', 'jumlah'])
            ->make(true);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $product = Product::where('id', $request->id_produk)->first();
        if (! $product) {
            return response()->json('Data gagal disimpan', 400);
        }

        $detail = new BuyDetail();
        $detail->buy_id = $request->buy_id;
        $detail->product_id = $product->id;
        $detail->harga_beli = $product->harga_produk_beli;
        $detail->jumlah = 1;
        $detail->subtotal = $product->harga_produk_beli;
        $detail->save();

        return response()->json('Data berhasil disimpan', 200);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\BuyDetail  $buyDetail
     * @return \Illuminate\Http\Response
     */
    public function show(BuyDetail $buyDetail)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\BuyDetail  $buyDetail
     * @return \Illuminate\Http\Response
     */
    public function edit(BuyDetail $buyDetail)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\BuyDetail  $buyDetail
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, BuyDetail $buyDetail)
    {
        $detail = BuyDetail::find($buyDetail);
        $detail->jumlah = $request->jumlah;
        $detail->subtotal = $detail->harga_beli * $request->jumlah;
        $detail->update();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\BuyDetail  $buyDetail
     * @return \Illuminate\Http\Response
     */
    public function destroy(BuyDetail $buyDetail)
    {
        $detail = BuyDetail::find($buyDetail);
        $detail->delete();

        return response(null, 204);
    }

    public function loadForm($diskon, $total)
    {
        $bayar = $total - ($diskon / 100 * $total);
        $data  = [
            'totalrp' => format_uang($total),
            'bayar' => $bayar,
            'bayarrp' => format_uang($bayar),
            'terbilang' => ucwords(terbilang($bayar). ' Rupiah')
        ];
        // dd($data);
        return response()->json($data);
    }
}
