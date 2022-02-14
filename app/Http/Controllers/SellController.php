<?php

namespace App\Http\Controllers;

use App\Sell;
use App\SellDetail;
use App\Product;
use Illuminate\Http\Request;

class SellController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $sell = Sell::orderBy('id', 'desc')->get();
        return view('sell.index', compact('sell'));
    }

    // public function data()
    // {
    //     $penjualan = Sell::with('customer')->orderBy('id', 'desc')->get();

    //     return datatables()
    //         ->of($penjualan)
    //         ->addIndexColumn()
    //         ->addColumn('total_item', function ($penjualan) {
    //             return format_uang($penjualan->total_item);
    //         })
    //         ->addColumn('total_harga', function ($penjualan) {
    //             return 'Rp. '. format_uang($penjualan->total_harga);
    //         })
    //         ->addColumn('bayar', function ($penjualan) {
    //             return 'Rp. '. format_uang($penjualan->bayar);
    //         })
    //         ->addColumn('tanggal', function ($penjualan) {
    //             return tanggal_indonesia($penjualan->created_at, false);
    //         })
    //         ->addColumn('kode_customer', function ($penjualan) {
    //             $customer = $penjualan->customer->kode_customer ?? '';
    //             return '<span class="label label-success">'. $customer .'</spa>';
    //         })
    //         ->editColumn('diskon', function ($penjualan) {
    //             return $penjualan->diskon . '%';
    //         })
    //         ->editColumn('kasir', function ($penjualan) {
    //             return $penjualan->user->name ?? '';
    //         })
    //         ->addColumn('aksi', function ($penjualan) {
    //             return '
    //             <div class="btn-group">
    //                 <button onclick="showDetail(`'. route('penjualan.show', $penjualan->id) .'`)" class="btn btn-xs btn-info btn-flat"><i class="fa fa-eye"></i></button>
    //                 <button onclick="deleteData(`'. route('penjualan.destroy', $penjualan->id) .'`)" class="btn btn-xs btn-danger btn-flat"><i class="fa fa-trash"></i></button>
    //             </div>
    //             ';
    //         })
    //         ->rawColumns(['aksi', 'kode_customer'])
    //         ->make(true);
    // }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $penjualan = new Sell();
        $penjualan->customer_id = null;
        $penjualan->total_item = 0;
        $penjualan->total_harga = 0;
        $penjualan->diskon = 0;
        $penjualan->bayar = 0;
        $penjualan->diterima = 0;
        $penjualan->id_user = auth()->id();
        $penjualan->save();

        session(['id_penjualan' => $penjualan->id_penjualan]);
        return redirect()->route('transaksi.index');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $penjualan = Sell::findOrFail($request->id);
        $penjualan->customer_id = $request->customer_id;
        $penjualan->total_item = $request->total_item;
        $penjualan->total_harga = $request->total;
        $penjualan->diskon = $request->diskon;
        $penjualan->bayar = $request->bayar;
        $penjualan->diterima = $request->diterima;
        $penjualan->update();

        $detail = SellDetail::where('sell_id', $penjualan->id)->get();
        foreach ($detail as $item) {
            $item->diskon = $request->diskon;
            $item->update();

            $produk = Product::find($item->product_id);
            $produk->stok_produk -= $item->jumlah;
            $produk->update();
        }

        return redirect()->route('transaksi.selesai');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Sell  $sell
     * @return \Illuminate\Http\Response
     */
    public function show(Sell $sell)
    {
        $detail = SellDetail::with('produk')->where('sell_id', $sell)->get();

        return datatables()
            ->of($detail)
            ->addIndexColumn()
            ->addColumn('kode_produk', function ($detail) {
                return '<span class="label label-success">'. $detail->produk->kode_produk .'</span>';
            })
            ->addColumn('nama_produk', function ($detail) {
                return $detail->produk->nama_produk;
            })
            ->addColumn('harga_jual', function ($detail) {
                return 'Rp. '. format_uang($detail->harga_produk_jual);
            })
            ->addColumn('jumlah', function ($detail) {
                return format_uang($detail->jumlah);
            })
            ->addColumn('subtotal', function ($detail) {
                return 'Rp. '. format_uang($detail->subtotal);
            })
            ->rawColumns(['kode_produk'])
            ->make(true);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Sell  $sell
     * @return \Illuminate\Http\Response
     */
    public function edit(Sell $sell)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Sell  $sell
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Sell $sell)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Sell  $sell
     * @return \Illuminate\Http\Response
     */
    public function destroy(Sell $sell)
    {
        $penjualan = Sell::find($sell);
        $detail    = SellDetail::where('sell_id', $penjualan->id)->get();
        foreach ($detail as $item) {
            $produk = Product::find($item->product_id);
            if ($produk) {
                $produk->stok_produk += $item->jumlah;
                $produk->update();
            }

            $item->delete();
        }

        $penjualan->delete();

        return response(null, 204);
    }

    //Modal
    public function showProducts()
    {
        $detail = SellDetail::with('product')->where('sell_id', $_POST['id'])->get();
        // $customer = $detail->customer->kode_customer ?? '';
        
        return response()->json(array(
            'status'=>'oke',
            'msg'=>view('sell.detail',compact('detail'))->render()),200);
    }

    // public function selesai()
    // {
    //     $setting = Setting::first();

    //     return view('penjualan.selesai', compact('setting'));
    // }

    // public function notaKecil()
    // {
    //     $setting = Setting::first();
    //     $penjualan = Penjualan::find(session('id_penjualan'));
    //     if (! $penjualan) {
    //         abort(404);
    //     }
    //     $detail = PenjualanDetail::with('produk')
    //         ->where('id_penjualan', session('id_penjualan'))
    //         ->get();
        
    //     return view('penjualan.nota_kecil', compact('setting', 'penjualan', 'detail'));
    // }

    // public function notaBesar()
    // {
    //     $setting = Setting::first();
    //     $penjualan = Penjualan::find(session('id_penjualan'));
    //     if (! $penjualan) {
    //         abort(404);
    //     }
    //     $detail = PenjualanDetail::with('produk')
    //         ->where('id_penjualan', session('id_penjualan'))
    //         ->get();

    //     $pdf = PDF::loadView('penjualan.nota_besar', compact('setting', 'penjualan', 'detail'));
    //     $pdf->setPaper(0,0,609,440, 'potrait');
    //     return $pdf->stream('Transaksi-'. date('Y-m-d-his') .'.pdf');
    // }
}
