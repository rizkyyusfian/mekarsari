@extends('layouts.sbadmin2')

@push('css')
<style>
    #myTable td {text-align: center; vertical-align: middle;}
</style>
@endpush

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
<a href="#modalCreate" data-toggle='modal' class="btn btn-success btn-xs btn-flat"><i class="fa fa-plus-circle"></i> Tambah User</a><br><br>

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

<div class="card shadow mb-4">
    <div class="card-header py-3"></div>
    <div class="card-body">
            <div class="table-responsive">
                <table id="myTable" class="table table-bordered">
                    <thead>
                        <tr style="text-align: center;">
                            <th width="5%">No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th width="15%"><i class="fa fa-cog"></i></th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $i = 0; @endphp
                        @foreach($data as $d)
                        @php $i += 1; @endphp
                        <tr>
                            <td>@php echo $i; @endphp</td>
                            <td>{{$d->name}}</td>
                            <td>{{$d->email}}</td>
                            <td>
                                <div class="btn-group" role="group" aria-label="Basic example">
                                    <a href="#modalEdit" data-toggle="modal" class="btn btn-xs btn-flat btn-info" onclick="EditForm({{ $d->id }})"><i class="fa fa-pencil"></i></a>
                                    <form role="form" method="POST" action="{{ url('user/'.$d->id) }}">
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