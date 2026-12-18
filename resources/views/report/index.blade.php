@extends('layouts.sbadmin2')

@section('title')
    Laporan Pendapatan {{ tanggal_indonesia($tanggalAwal, false) }} s/d {{ tanggal_indonesia($tanggalAkhir, false) }}
@endsection

@push('css')
<link rel="stylesheet" href="{{ asset('/AdminLTE-2/bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css') }}">
@endpush

@section('content')
<h1 class="h3 mb-2 text-gray-800">Laporan Pendapatan</h1>
@if (session('status'))
    <div class="alert alert-success alert-dismissible" style="display: none;">{{ session('status') }}</div>
@endif
@if (session('error'))
    <div class="alert alert-danger alert-dismissible" style="display: none;">{{ session('error') }}</div>
@endif
<div class="row">
    <div class="col-lg-12">
        <div class="box">
            <div class="row">
                <div class="col-md-6 box-header with-border">
                    <button onclick="updatePeriode()" class="btn btn-info btn-xs btn-flat"><i class="fa fa-plus-circle"></i> Ubah Periode</button>
                    <a href="{{ route('report.export_pdf', [$tanggalAwal, $tanggalAkhir]) }}" target="_blank" class="btn btn-success btn-xs btn-flat"><i class="fa fa-file-excel-o"></i> Export PDF</a>
                </div>
                <div class="col-md-6 box-header with-border text-right">
                    {{-- <a href="{{ route('report.product') }}" class="btn btn-primary btn-xs btn-flat">Transaksi Setiap Produk</a> --}}
                    <form role="form" method="POST" action="{{ route('report.product') }}">
                        @csrf
                        <input type="hidden" class="form-control" id="report_month" name="report_month" value="{{ \Carbon\Carbon::now()->month }}">
                        <input type="hidden" class="form-control" id="report_year" name="report_year" value="{{ \Carbon\Carbon::now()->year }}">
                        <button type="submit" class="btn btn-primary btn-xs btn-flat">Transaksi Setiap Produk</button>
                    </form>
                </div>
            </div>
            <div class="box-body table-responsive">
                <table class="table table-stiped table-bordered">
                    <thead>
                        <th width="5%">No</th>
                        <th>Tanggal</th>
                        <th>Penjualan</th>
                        <th>Pembelian</th>
                        <th>Pendapatan</th>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>

@includeIf('report.form')
@endsection

@push('scripts')
<script src="{{ asset('/AdminLTE-2/bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js') }}"></script>
<script>
    let table;

    $(function () {
        table = $('.table').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            autoWidth: false,
            ajax: {
                url: '{{ route('report.data', [$tanggalAwal, $tanggalAkhir]) }}',
            },
            columns: [
                {data: 'DT_RowIndex', searchable: false, sortable: false},
                {data: 'tanggal'},
                {data: 'penjualan'},
                {data: 'pembelian'},
                {data: 'pendapatan'}
            ],
            dom: 'Brt',
            bSort: false,
            bPaginate: false,
        });

        $('.datepicker').datepicker({
            format: 'yyyy-mm-dd',
            autoclose: true
        });
    });

    function updatePeriode() {
        $('#modal-form').modal('show');
    }
</script>
@endpush