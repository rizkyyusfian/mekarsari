<div class="modal-header">
    <h4 class="modal-title">Detail Pembelian</h4>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
    
</div>
<div class="modal-body">
    <table class="table table-striped table-bordered table-detail">
        <thead>
            <th width="5%">No</th>
            <th>Kode</th>
            <th>Nama</th>
            <th>Harga</th>
            <th>Jumlah</th>
            <th>Subtotal</th>
        </thead>
        <tbody>
            @foreach($detail as $d )
            <tr style="text-align: center;" id="tr_{{ $d->id }}">
                <td>{{$d->id}}</td>
                <td>{{$d->product->kode_produk}}</td>
                <td>{{$d->product->nama_produk}}</td>
                <td>Rp. {{format_uang($d->harga_beli)}}</td>
                <td>{{format_uang($d->jumlah)}}</td>
                <td>Rp. {{format_uang($d->subtotal)}}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>