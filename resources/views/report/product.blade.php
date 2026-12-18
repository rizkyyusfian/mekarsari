@extends('layouts.sbadmin2')

@section('title')
    Laporan Pendapatan Tiap Produk
@endsection

@push('css')
<link rel="stylesheet" href="{{ asset('/AdminLTE-2/bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css') }}">
@endpush

@section('content')
<h1 class="h3 mb-2 text-gray-800">Daftar Pendapatan Produk</h1>
@if (session('status'))
    <div class="alert alert-success alert-dismissible" style="display: none;">{{ session('status') }}</div>
@endif
@if (session('error'))
    <div class="alert alert-danger alert-dismissible" style="display: none;">{{ session('error') }}</div>
@endif
<div class="row">
    <div class="col-lg-12">
        <div class="box">
            <form role="form" method="POST" action="{{ route('report.product') }}">
                <div class="row box-header with-border">
                    @csrf
                    <div class="col-md-3">
                        <select class="custom-select" id="report_product" name="report_product">
                            {{-- @if ($produk !== null) <option value="{{$produk->id}}" selected>{{$produk->nama_produk}}</option> @endif --}}
                            <option selected>Pilih Produk</option>
                            @foreach ($product as $p)
                            <option value="{{ $p->id }}">{{ $p->nama_produk }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select class="custom-select" id="report_month" name="report_month">
                            {{-- @if ($bulan !== null) <option value="{{ $bulan }}" selected>{{ DateTime::createFromFormat('!m', $bulan)->format('F') }}</option> @endif --}}
                            <option selected>Pilih Bulan</option>
                            <option value="1">Januari</option>
                            <option value="2">Februari</option>
                            <option value="3">Maret</option>
                            <option value="4">April</option>
                            <option value="5">Mei</option>
                            <option value="6">Juni</option>
                            <option value="7">Juli</option>
                            <option value="8">Agustus</option>
                            <option value="9">September</option>
                            <option value="10">Oktober</option>
                            <option value="11">November</option>
                            <option value="12">Desember</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <div class='input-group' id='datetimepicker1' data-td-target-input='nearest' data-td-target-toggle='nearest'>
                            <input id='datetimepicker1Input' name="report_year" type='text' class='form-control' data-td-target='#datetimepicker1' data-td-toggle='datetimepicker'/>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary btn-xs btn-flat ">Pilih</button>
                    </div>
                </div>
            </form>
            
            
            <div class="box-body table-responsive">
                <div>
                    @if ($bulan !== null)
                        <h3>Bulan @php echo date('F', mktime(0, 0, 0, $bulan, 10)); @endphp</h3>
                    @endif
                </div>
                <table class="table table-stiped table-bordered">
                    <thead class="text-center">
                        <th width="5%">No</th>
                        <th>Nama Produk</th>
                        <th>Jumlah Terjual</th>
                        <th>Total Terjual</th>
                    </thead>
                    <tbody>
                        @if ($data !== null)
                            @php $i=0; $jumlah=0; $total=0; @endphp
                            @foreach ($data as $d)
                            <tr>
                                @php $i+=1; @endphp 
                                <td> @php echo $i; @endphp</td>
                                <td>{{$d->product->nama_produk}}</td>
                                <td>{{$d->jumlah}}</td>
                                <td>Rp. {{format_uang(($d->subtotal))}}</td>
                            </tr>
                            @php
                                $jumlah += $d->jumlah;
                                $total += $d->subtotal;
                            @endphp
                            @endforeach
                            <tr>
                                <td class="text-right" colspan="2"><b>Total</b></td>
                                <td><b>@php echo $jumlah @endphp</b></td>
                                <td><b>Rp. @php echo format_uang($total) @endphp</b></td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@includeIf('report.form')
@endsection

@push('scripts')
<script>
    new tempusDominus.TempusDominus(document.getElementById('datetimepicker1'), {
        display: {
            viewMode: 'years',
            components: {
                decades: true,
                year: true,
                month: false,
                date: false,
                hours: false,
                minutes: false,
                seconds: false
            }
        }
    });

    new tempusDominus.TempusDominus(document.getElementById('datetimepicker3'), {
   display: {
     viewMode: 'clock',
     components: {
       decades: false,
       year: false,
       month: false,
       date: false,
       hours: true,
       minutes: true,
       seconds: false
     }
   }
 });
</script>
@endpush