@extends('layouts.sbadmin2')

@push('css')
<style>
    #myTable td {text-align: center; vertical-align: middle;}
</style>
@endpush

{{-- @section('title')
    Daftar Produk
@endsection --}}

@section('content')
<!-- Page Heading -->
<h1 class="h3 mb-2 text-gray-800">Daftar Produk</h1>
@if (session('status'))
    <div class="alert alert-success alert-dismissible" style="display: none;">{{ session('status') }}</div>
@endif
@if (session('error'))
    <div class="alert alert-danger alert-dismissible" style="display: none;">{{ session('error') }}</div>
@endif
<a href="#modalCreate" data-toggle='modal' class="btn btn-success btn-xs btn-flat"><i class="fa fa-plus-circle"></i> Tambah Produk</a><br><br>

<!-- CREATE WITH MODAL -->
<div class="modal fade" id="modalCreate" tabindex="-1" role="basic" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content" >
            <form role="form" method="POST" action="{{ url('products') }}" enctype="multipart/form-data" class="form-produk">
                @csrf
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                    <h4 class="modal-title">Add New Product</h4>
                </div>
                <div class="modal-body">
                    @csrf
                    <div class="form-body">
                        <div class="form-group">
                            <label>Nama</label>
                            <input type="text" class="form-control" id='nama' name='nama' placeholder="Type your name" required>
                        </div>
                        <div class="form-group">
                            <label >Kategori</label>
                            <select class="form-control" id='category_id' name='category_id'>
                            <option value="">Choose</option>
                            @foreach($cat as $c)
                            <option value="{{ $c->id }}">{{ $c->nama_kategori }}</option>
                            @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Harga Beli</label>
                            <input type="number" class="form-control" id='hargabeli' name='hargabeli' placeholder="Type your buy price" required>
                        </div>
                        <div class="form-group">
                            <label>Harga Jual</label>
                            <input type="number" class="form-control" id='hargajual' name='hargajual' placeholder="Type your sell price" required>
                        </div>
                        <div class="form-group">
                            <label>Diskon (%)</label>
                            <input type="number" class="form-control" id='diskon' name='diskon' placeholder="Type your diskon" value="0">
                        </div>
                        <div class="form-group">
                            <label >Stok</label>
                            <input type="number" class="form-control" id='stok' name='stok' placeholder="Type your phone number" required>
                        </div>
                        <div class="form-group">
                            <label>Foto</label>
                            <input type="file" value="" name="foto" class="form-control" id="foto" placeholder="Gambar" onchange="document.getElementById('output').src = window.URL.createObjectURL(this.files[0])" required>
                        </div>
                        <img id="output" src="" width="200px" height="200px">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-info">Submit</button>
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- EDIT WITH MODAL-->
<div class="modal fade" id="modalEdit" tabindex="-1" role="basic" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content" id="modalContent">
            <div style="text-align: center;">
                <!-- <img src="{{ asset('res/loading.gif') }}"> -->
            </div>
        </div>
    </div>
</div>


<!-- DataTales Example -->
<div class="card shadow mb-4">
    <div class="card-header py-3"></div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="myTable">
                <thead>
                    <tr style="text-align: center;">
                        {{-- <th width="5%">
                            <input type="checkbox" name="select_all" id="select_all">
                        </th> --}}
                        <th width="5%">No</th>
                        <th width="10%">Kode</th>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th width="10%">Harga Beli</th>
                        <th width="10%">Harga Jual</th>
                        <th width="5%">Diskon</th>
                        <th width="5%">Stok</th>
                        <th>Foto</th>
                        <th width="15%"><i class="fa fa-cog"></i></th>
                    </tr>
                </thead>
                <tbody>
                    @php $i = 0; @endphp
                    @foreach($data as $d)
                    @php $i += 1; @endphp
                    <tr style="text-align: center;" id="tr_{{ $d->id }}">
                        {{-- <td><input type="checkbox" name="product_id[]" value="'{{$d->id}}'"></td> --}}
                        <td>@php echo $i; @endphp</td>
                        <td><span class="badge  badge-success">{{$d->kode_produk}}</span></td>
                        <td>{{$d->nama_produk}}</td>
                        <td>{{$d->Category->nama_kategori}}</td>
                        <td>Rp. {{format_uang($d->harga_produk_beli)}}</td>
                        <td>Rp. {{format_uang($d->harga_produk_jual)}}</td>
                        <td>{{$d->diskon_produk}}%</td>
                        <td>{{$d->stok_produk}}</td>
                        <td><img src="{{asset('data_mekarsari/image/product/'.$d->foto_produk)}}" height='40px'/></td>
                        <td>
                            <div class="btn-group" role="group" aria-label="Basic example">
                                <a href="#modalEdit" data-toggle="modal" class="btn btn-xs btn-flat btn-info" onclick="EditForm({{ $d->id }})"><i class="fa fa-pencil"></i></a>
                                <form role="form" method="POST" action="{{ url('products/'.$d->id) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-xs btn-flat btn-danger" onclick="if(!confirm('apakah anda yakin ingin menghapus data ini?')) return false"><i class="fa fa-trash"></i></button>
                                    {{-- <input type="submit" value="Delete" class="btn btn-xs btn-flat btn-danger" onclick="if(!confirm('apakah anda yakin ingin menghapus data ini?')) return false"> --}}
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
<!-- /.container-fluid -->
@endsection

@section('javascript')
<script>

// $(function () {
//     $('[name=select_all]').on('click', function () {
//             $(':checkbox').prop('checked', this.checked);
//         });
// });
    
function EditForm(id) {
  $.ajax({
    type:'POST',
    url:'{{route("product.EditForm")}}',
    data:{'_token':'<?php echo csrf_token() ?>',
          'id':id
         },
    success: function(data){
      $('#modalContent').html(data.msg)
    }
  });
}

function deleteSelected(url) {
        if ($('input:checked').length > 1) {
            if (confirm('Yakin ingin menghapus data terpilih?')) {
                $.post(url, $('.form-produk').serialize())
                    .done((response) => {
                        table.ajax.reload();
                    })
                    .fail((errors) => {
                        alert('Tidak dapat menghapus data');
                        return;
                    });
            }
        } else {
            alert('Pilih data yang akan dihapus');
            return;
        }
    }
</script>
@endsection