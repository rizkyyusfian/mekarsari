@extends('layoutsbackend.sbadmin2')

@section('content')
<!-- Page Heading -->
<h1 class="h3 mb-2 text-gray-800">SUPPLIER</h1>
<p class="mb-4">DataTables is a third party plugin that is used to generate the demo table below. For more information about DataTables, please visit the <a target="_blank" href="https://datatables.net">official DataTables documentation</a>.</p>
@if (session('status'))
    <div class="note note-success">{{ session('status') }}</div>
@endif
@if (session('error'))
    <div class="note note-danger">{{ session('error') }}</div>
@endif
<a href="{{ url('suppliers/create') }}" class="btn btn-info btn-sm"> Tambah Supplier</a><br><br>
<a href="#modalCreate" data-toggle='modal' class="btn btn-info btn-sm">+ Supplier with Modal</a><br><br>

<!-- CREATE WITH MODAL -->
<div class="modal fade" id="modalCreate" tabindex="-1" role="basic" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content" >
            <form role="form" method="POST" action="{{ url('suppliers') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                    <h4 class="modal-title">Add New Supplier</h4>
                </div>
                <div class="modal-body">
                    @csrf
                    <div class="form-body">
                        <div class="form-group">
                            <label >Nama</label>
                            <input type="text" class="form-control" id='nama' name='nama' placeholder="Type your name" required>
                        </div>
                        <div class="form-group">
                            <label>Alamat</label>
                            <textarea class="form-control" rows="3" id='alamat' name='alamat' placeholder="Type your address"></textarea>
                        </div>
                        <div class="form-group">
                            <label >Telepon</label>
                            <input type="number" class="form-control" id='telepon' name='telepon' placeholder="Type your phone number" required>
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
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">DataTables Example</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="myTable" width="100%" cellspacing="0">
                <thead>
                    <tr style="text-align: center;">
                        <th>Id</th>
                        <th>Nama</th>
                        <th>Alamat</th>
                        <th>Telepon</th>
                        <th>Foto</th>
                        <th>Edit</th>
                        <th>Delete</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data as $d)
                    <tr style="text-align: center;" id="tr_{{ $d->id }}">
                        <td>{{$d->id}}</td>
                        <td>{{$d->nama_supplier}}</td>
                        <td>{{$d->alamat_supplier}}</td>
                        <td>{{$d->telepon_supplier}}</td>
                        <td><img src="{{asset('data_mekarsari/image/supplier/'.$d->foto_supplier)}}" height='40px'/></td>
                        <td>
                            <a href="#modalEdit" data-toggle="modal" class="btn btn-xs btn-warning" onclick="EditForm({{ $d->id }})">Edit</a>
                        </td>
                        <td>
                            <form role="form" method="POST" action="{{ url('suppliers/'.$d->id) }}">
                                @csrf
                                @method('DELETE')
                                <input type="submit" value="Delete" class="btn btn-xs btn-danger" onclick="if(!confirm('apakah anda yakin ingin menghapus data ini?')) return false">
                            </form>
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
function EditForm(id)
{
  $.ajax({
    type:'POST',
    url:'{{route("supplier.EditForm")}}',
    data:{'_token':'<?php echo csrf_token() ?>',
          'id':id
         },
    success: function(data){
      $('#modalContent').html(data.msg)
    }
  });
}
</script>
@endsection