@extends('layouts.sbadmin2')

@section('title')
    Daftar Pembelian
@endsection

@section('content')
<h1 class="h3 mb-2 text-gray-800">Daftar Pembelian</h1>
@if (session('status'))
    <div class="alert alert-success alert-dismissible" >{{ session('status') }}</div>
@endif
@if (session('error'))
    <div class="alert alert-danger alert-dismissible" >{{ session('error') }}</div>
@endif
<div class="row">
    <div class="col-lg-12">
        <div class="box">
            <div class="box-header with-border">
                <button onclick="addForm()" class="btn btn-success btn-xs btn-flat"><i class="fa fa-plus-circle"></i> Transaksi Baru</button>
                @empty(! session('buyid'))
                <a href="{{ route('buydetail.index') }}" class="btn btn-info btn-xs btn-flat"><i class="fa fa-pencil"></i> Transaksi Aktif</a>
                @endempty
            </div><br>
            <div class="box-body table-responsive">
                <table id="myTable" class="table table-stiped table-bordered table-pembelian">
                    <thead style="text-align: center;">
                        <th width="5%">No</th>
                        <th>Tanggal</th>
                        <th>Supplier</th>
                        <th width="5%">Total Item</th>
                        <th>Total Harga</th>
                        <th>Diskon</th>
                        <th>Total Bayar</th>
                        <th width="15%"><i class="fa fa-cog"></i></th>
                    </thead>
                    <tbody>
                        @php $i = 0; @endphp
                        @foreach($buy as $b)
                        @php $i += 1; @endphp
                        <tr style="text-align: center;" id="tr_{{ $b->id }}">
                            <td>@php echo $i; @endphp</td>
                            <td>{{tanggal_indonesia($b->created_at, false)}}</td>
                            <td>{{$b->supplier->nama_supplier}}</td>
                            <td>{{format_uang($b->total_item)}}</td>
                            <td>Rp. {{format_uang($b->total_harga)}}</td>
                            <td>{{$b->diskon}}%</td>
                            <td>Rp. {{format_uang($b->bayar)}}</td>
                            <td>
                                <div class="btn-group">
                                    <button data-target='#myModal' data-toggle='modal' onclick='showProducts({{ $b->id }})' class="btn btn-xs btn-info btn-flat"><i class="fa fa-eye"></i></button>
                                    <button onclick="deleteData( '{{ route('buy.destroy', $b->id) }}' )" class="btn btn-xs btn-danger btn-flat"><i class="fa fa-trash"></i></button>
                                </div>
                            </td>
                            {{-- <td>
                                <button data-target='#myModal' data-toggle='modal' onclick='showProducts({{ $b->id }})' class="btn btn-xs btn-info btn-flat"><i class="fa fa-eye"></i></button>
                                <form role="form" method="POST" action="{{ url('buy/'.$b->id) }}">
                                    @csrf
                                    @method('DELETE')
                                    <input type="submit" value="Delete" class="btn btn-xs btn-danger" onclick="if(!confirm('apakah anda yakin ingin menghapus data ini?')) return false">
                                </form>
                            </td> --}}
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- MODAL v2 -->
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="modal-detail">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" id="showproducts">
        </div>
    </div>
</div>


@includeIf('buy.supplier')
{{-- @includeIf('buy.detail') --}}
@endsection

@push('scripts')
<script>
    function showProducts(id){
        $.ajax({
            type:'POST',
            url:'{{route("buy.showProducts")}}',
            data:{'_token':'<?php echo csrf_token() ?>',
                'id':id
                },
            success: function(data){
            $('#showproducts').html(data.msg)
            }
        });
    }

    let table, table1;
    table = $('.table-pembelian');

    // $(function () {
    //     table = $('.table-pembelian').DataTable({
    //         responsive: true,
    //         processing: true,
    //         serverSide: true,
    //         autoWidth: false,
    //         ajax: {
    //             url: '{{ route('buy.data') }}',
    //         },
    //         columns: [
    //             {data: 'DT_RowIndex', searchable: false, sortable: false},
    //             {data: 'tanggal'},
    //             {data: 'supplier'},
    //             {data: 'total_item'},
    //             {data: 'total_harga'},
    //             {data: 'diskon'},
    //             {data: 'bayar'},
    //             {data: 'aksi', searchable: false, sortable: false},
    //         ]
    //     });

    //     $('.table-supplier').DataTable();
    //     table1 = $('.table-detail').DataTable({
    //         processing: true,
    //         bSort: false,
    //         dom: 'Brt',
    //         columns: [
    //             {data: 'DT_RowIndex', searchable: false, sortable: false},
    //             {data: 'kode_produk'},
    //             {data: 'nama_produk'},
    //             {data: 'harga_beli'},
    //             {data: 'jumlah'},
    //             {data: 'subtotal'},
    //         ]
    //     })
    // });

    function addForm() {
        $('#modal-supplier').modal('show');
    }

    function showDetail(url) {
        $('#modal-detail').modal('show');

        // table1.ajax.url(url);
        // table1.ajax.reload();
    }

    function deleteData(url) {
        if (confirm('Yakin ingin menghapus data terpilih?')) {
            $.post(url, {
                    '_token': $('[name=csrf-token]').attr('content'),
                    '_method': 'delete'
                })
                .done((response) => {
                    window.location.reload();
                    // $('.table-pembelian').ajax.reload();
                    // table.ajax.reload();
                })
                .fail((errors) => {
                    alert('Tidak dapat menghapus data');
                    return;
                });
        }
    }
</script>
@endpush