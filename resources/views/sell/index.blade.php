@extends('layouts.sbadmin2')

@section('title')
    Daftar Penjualan
@endsection

@section('content')
<h1 class="h3 mb-2 text-gray-800">Daftar Penjualan</h1>
@if (session('status'))
    <div class="alert alert-success alert-dismissible" >{{ session('status') }}</div>
@endif
@if (session('error'))
    <div class="alert alert-danger alert-dismissible" >{{ session('error') }}</div>
@endif
<div class="row">
    <div class="col-lg-12">
        <div class="box">
            <div class="box-body table-responsive">
                <table id="myTable" class="table table-stiped table-bordered table-penjualan">
                    <thead style="text-align: center;">
                        <th width="5%">No</th>
                        <th>Tanggal</th>
                        <th>Kode Member</th>
                        <th>Total Item</th>
                        <th>Total Harga</th>
                        <th>Diskon</th>
                        <th>Total Bayar</th>
                        <th>Kasir</th>
                        <th width="15%"><i class="fa fa-cog"></i></th>
                    </thead>
                    <tbody>
                        @php $i = 0; @endphp
                        @foreach($sell as $s)
                        @php $i += 1; @endphp
                        <tr style="text-align: center;" id="tr_{{ $s->id }}">
                            <td>@php echo $i; @endphp</td>
                            <td>{{tanggal_indonesia($s->created_at, false)}}</td>
                            <td>{{$s->customer->kode_customer ?? '-'}}</td>
                            <td>{{format_uang($s->total_item)}}</td>
                            <td>Rp. {{format_uang($s->total_harga)}}</td>
                            <td>{{$s->diskon}}%</td>
                            <td>Rp. {{format_uang($s->bayar)}}</td>
                            <td>{{$s->user->name}}</td>
                            <td>
                                <div class="btn-group">
                                    <button data-target='#myModal' data-toggle='modal' onclick='showProducts({{ $s->id }})' class="btn btn-xs btn-info btn-flat"><i class="fa fa-eye"></i></button>
                                    <button onclick="deleteData( '{{ route('sell.destroy', $s->id) }}')" class="btn btn-xs btn-danger btn-flat"><i class="fa fa-trash"></i></button>
                                </div>
                            </td>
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

@endsection

@push('scripts')
<script>
    function showProducts(id){
        $.ajax({
            type:'POST',
            url:'{{route("sell.showProducts")}}',
            data:{'_token':'<?php echo csrf_token() ?>',
                'id':id
                },
            success: function(data){
            $('#showproducts').html(data.msg)
            }
        });
    }
    // let table, table1;

    // $(function () {
    //     table = $('.table-penjualan').DataTable({
    //         responsive: true,
    //         processing: true,
    //         serverSide: true,
    //         autoWidth: false,
    //         ajax: {
    //             url: '{{ route('sell.data') }}',
    //         },
    //         columns: [
    //             {data: 'DT_RowIndex', searchable: false, sortable: false},
    //             {data: 'tanggal'},
    //             {data: 'kode_customer'},
    //             {data: 'total_item'},
    //             {data: 'total_harga'},
    //             {data: 'diskon'},
    //             {data: 'bayar'},
    //             {data: 'kasir'},
    //             {data: 'aksi', searchable: false, sortable: false},
    //         ]
    //     });

    //     table1 = $('.table-detail').DataTable({
    //         processing: true,
    //         bSort: false,
    //         dom: 'Brt',
    //         columns: [
    //             {data: 'DT_RowIndex', searchable: false, sortable: false},
    //             {data: 'kode_produk'},
    //             {data: 'nama_produk'},
    //             {data: 'harga_jual'},
    //             {data: 'jumlah'},
    //             {data: 'subtotal'},
    //         ]
    //     })
    // });

    function showDetail(url) {
        $('#modal-detail').modal('show');

        table1.ajax.url(url);
        table1.ajax.reload();
    }

    function deleteData(url) {
        if (confirm('Yakin ingin menghapus data terpilih?')) {
            $.post(url, {
                    '_token': $('[name=csrf-token]').attr('content'),
                    '_method': 'delete'
                })
                .done((response) => {
                    window.location.reload();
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