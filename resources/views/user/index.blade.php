@extends('layouts.sbadmin2')

{{-- @section('title')
    Daftar User
@endsection --}}

{{-- @section('breadcrumb')
    @parent
    <li class="active">Daftar User</li>
@endsection --}}

@section('content')
<!-- Page Heading -->
<h1 class="h3 mb-2 text-gray-800">Daftar User</h1>
@if (session('status'))
    <div class="alert alert-success">{{ session('status') }}</div>
@endif
@if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif
<a href="#modalCreate" data-toggle='modal' class="btn btn-info btn-sm">Tambah User</a><br><br>

<!-- CREATE WITH MODAL -->
<div class="modal fade" id="modalCreate" tabindex="-1" role="basic" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content" >
            <form role="form" method="POST" action="{{ url('user') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                    <h4 class="modal-title">Add New User</h4>
                </div>
                <div class="modal-body">
                    @csrf
                    <div class="form-body">
                        <div class="form-group">
                            <label >Nama</label>
                            <input type="text" class="form-control" id='name' name='name' placeholder="Type your name">
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="text" class="form-control" id='email' name='email' placeholder="Type your email">
                        </div>
                        <div class="form-group">
                            <label >Password</label>
                            <input type="password" class="form-control" id='password' name='password' placeholder="Type your Passoword">
                        </div>
                        <div class="form-group">
                            <label >Konfirmasi Password</label>
                            <input type="password" class="form-control" id='confirmpassword' name='confirmpassword' placeholder="Type your Password">
                            <span id='message'></span>
                        </div>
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

<div class="row">
    <div class="col-lg-12">
        <div class="box">
            <div class="box-body table-responsive">
                <table id="myTable" class="table table-stiped table-bordered">
                    <thead>
                        <th width="5%">No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Edit</th>
                        <th>Delete</th>
                    </thead>
                    <tbody>
                        @foreach($data as $d)
                        <tr style="text-align: center;" id="tr_{{ $d->id }}">
                            <td>{{$d->id}}</td>
                            <td>{{$d->name}}</td>
                            <td>{{$d->email}}</td>
                            <td>
                                <a href="#modalEdit" data-toggle="modal" class="btn btn-xs btn-warning" onclick="EditForm({{ $d->id }})">Edit</a>
                            </td>
                            <td>
                                <form role="form" method="POST" action="{{ url('user/'.$d->id) }}">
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
</div>

<!-- EDIT WITH MODAL-->
<div class="modal fade" id="modalEdit" tabindex="-1" role="basic" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content" id="modalContent">
            <div style="text-align: center;">
                {{-- <!-- <img src="{{ asset('res/loading.gif') }}"> --> --}}
            </div>
        </div>
    </div>
</div>

{{-- @includeIf('user.Editform') --}}
@endsection

@push('scripts')
<script>
    function EditForm(id)
    {
        $.ajax({
            type:'POST',
            url:'{{route("user.EditForm")}}',
            data:{'_token':'<?php echo csrf_token() ?>',
                    'id':id
                    },
            success: function(data){
                $('#modalContent').html(data.msg);

                $('#passwordEdit, #confirmpasswordEdit').on('keyup', function () {
                    if ($('#passwordEdit').val() == $('#confirmpasswordEdit').val()) {
                        $('#messageEdit').html('Password Sama').css('color', 'green');
                    } else 
                        $('#messageEdit').html('Password Tidak Sama').css('color', 'red');
                });
            }
        });
    }

    $('#password, #confirmpassword').on('keyup', function () {
        if ($('#password').val() == $('#confirmpassword').val()) {
            $('#message').html('Password Sama').css('color', 'green');
            
        } else 
            $('#message').html('Password Tidak Sama').css('color', 'red');
    });
</script>
@endpush