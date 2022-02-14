<?php

namespace App\Http\Controllers;

use App\SellDetail;
use App\Sell;
use App\Customer;
use App\Product;
use Illuminate\Http\Request;

class SellDetailController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $produk = Product::orderBy('nama_produk')->get();
        $customer = Customer::orderBy('nama_customer')->get();
        $diskon = 0; //Setting::first()->diskon ?? 0;

        $sell_id = session('sellid');
        $penjualan = Sell::find($sell_id);
        $customerSelected = $penjualan->customer ?? new Customer();
        return view('selldetail.index', compact('produk', 'customer', 'diskon', 'sell_id', 'penjualan', 'customerSelected'));

        // Cek apakah ada transaksi yang sedang berjalan
        // if ($id_penjualan = session('sell_id')) {
        //     $penjualan = Sell::find($id_penjualan);
        //     $memberSelected = $penjualan->customer ?? new Customer();

        //     return view('selldetail.index', compact('produk', 'member', 'diskon', 'id_penjualan', 'penjualan', 'memberSelected'));
        // } else {
        //     if (auth()->user()->level == 1) {
        //         return redirect()->route('transaksi.baru');
        //     } else {
        //         return redirect()->route('home');
        //         return redirect()->route('transaksi.baru');
        //     }
        //     return redirect()->route('home');
        // }
    }

    public function data($id)
    {
        $detail = SellDetail::with('product')->where('sell_id', $id)->get();

        $data = array();
        $total = 0;
        $total_item = 0;

        foreach ($detail as $item) {
            $row = array();
            $row['kode_produk'] = '<span class="label label-success">'. $item->product['kode_produk'] .'</span';
            $row['nama_produk'] = $item->product['nama_produk'];
            $row['harga_jual']  = 'Rp. '. format_uang($item->harga_jual);
            $row['jumlah']      = '<input type="number" class="form-control input-sm quantity" data-id="'. $item->id .'" value="'. $item->jumlah .'">';
            $row['diskon']      = $item->diskon . '%';
            $row['subtotal']    = 'Rp. '. format_uang($item->subtotal);
            $row['aksi']        = '<div class="btn-group"><button onclick="deleteData(`'. route('transaksi.destroy', $item->id) .'`)" class="btn btn-xs btn-danger btn-flat"><i class="fa fa-trash"></i></button></div>';
            $data[] = $row;

            $total += $item->harga_jual * $item->jumlah - (($item->diskon * $item->jumlah) / 100 * $item->harga_jual);;
            $total_item += $item->jumlah;
        }
        $data[] = [
            'kode_produk' => '
                <div class="total hide">'. $total .'</div>
                <div class="total_item hide">'. $total_item .'</div>',
            'nama_produk' => '',
            'harga_jual'  => '',
            'jumlah'      => '',
            'diskon'      => '',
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
        $produk = Product::where('id', $request->id_produk)->first();
        if (! $produk) {
            return response()->json('Data gagal disimpan', 400);
        }

        $detail = new SellDetail();
        $detail->sell_id = $request->sell_id;
        $detail->product_id = $produk->id;
        $detail->harga_jual = $produk->harga_produk_jual;
        $detail->jumlah = 1;
        $detail->diskon = $produk->diskon_produk;
        $detail->subtotal = $produk->harga_produk_jual - ($produk->diskon_produk / 100 * $produk->harga_produk_jual);;
        $detail->save();

        return response()->json('Data berhasil disimpan', 200);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\SellDetail  $sellDetail
     * @return \Illuminate\Http\Response
     */
    public function show(SellDetail $sellDetail)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\SellDetail  $sellDetail
     * @return \Illuminate\Http\Response
     */
    public function edit(SellDetail $sellDetail)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\SellDetail  $sellDetail
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $sellDetail)
    {
        $detail = SellDetail::find($sellDetail);
        $detail->jumlah = $request->jumlah;
        $detail->subtotal = $detail->harga_jual * $request->jumlah - (($detail->diskon * $request->jumlah) / 100 * $detail->harga_jual);;
        $detail->update();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\SellDetail  $sellDetail
     * @return \Illuminate\Http\Response
     */
    public function destroy($sellDetail)
    {
        $detail = SellDetail::find($sellDetail);
        $detail->delete();

        return response(null, 204);
    }

    public function loadForm($diskon = 0, $total = 0, $diterima = 0)
    {
        $bayar   = $total - ($diskon / 100 * $total);
        $kembali = ($diterima != 0) ? $diterima - $bayar : 0;
        $data    = [
            'totalrp' => format_uang($total),
            'bayar' => $bayar,
            'bayarrp' => format_uang($bayar),
            'terbilang' => ucwords(terbilang($bayar). ' Rupiah'),
            'kembalirp' => format_uang($kembali),
            'kembali_terbilang' => ucwords(terbilang($kembali). ' Rupiah'),
        ];

        return response()->json($data);
    }
}
