@extends('layoutsbackend.sbadmin2')

@section('content')
<!-- Page Heading -->
<h1 class="h3 mb-2 text-gray-800">Tables</h1>
    <p class="mb-4">DataTables is a third party plugin that is used to generate the demo table below. For more information about DataTables, please visit the <a target="_blank" href="https://datatables.net">official DataTables documentation</a>.</p>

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
                            <th >Id</th>
                            <th>Nama</th>
                            <th>Alamat</th>
                            <th>Foto</th>
                            <th>Edit</th>
                            <th>Delete</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $d)
                        <tr style="text-align: center;" id="tr_{{ $d->id }}">
                            <td>{{$d->id}}</td>
                            <td class="editable" id="td-nama_supplier-{{$d->id}}">{{$d->nama_supplier}}</td>
                            <td class="editable" id="td-alamat_supplier-{{$d->id}}">{{$d->alamat_supplier}}</td>
                            <td></td>
                            <td>
                                <a href="{{ url('suppliers/'.$d->id.'/edit') }}" class="btn btn-xs btn-info">Edit</a>
                                <a href="#modalEdit" data-toggle="modal" class="btn btn-xs btn-warning" onclick="getEditForm2({{ $d->id }})">Edit Modal</a>
                            </td>
                            <td>
                                <form role="form" method="POST" action="{{ url('suppliers/'.$d->id) }}">
                                    <input type="submit" value="Delete" class="btn btn-xs btn-danger" onclick="if(!confirm('are you sure to delete this record ?')) return false">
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
<!-- /.container-fluid -->
@endsection