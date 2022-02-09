@extends('layoutsbackend.sbadmin2')

@section('content')
<h1 class="h3 mb-2 text-gray-800">SUPPLIER</h1>

<form role="form" method="POST" action="{{ url('products') }}" enctype="multipart/form-data">
  @csrf
  <div class="modal-header">
      <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
      <h4 class="modal-title">Add New Product</h4>
  </div>
  <div class="modal-body">
      @csrf
      <div class="form-body">
          <div class="form-group">
              <label >Nama</label>
              <input type="text" class="form-control" id='nama' name='nama' placeholder="Type your name" required>
          </div>
          <div class="form-group">
              <label>Harga Beli</label>
              <input type="number" class="form-control" id='hargabeli' name='hargabeli' placeholder="Type your phone number" required>
          </div>
          <div class="form-group">
            <label>Harga Jual</label>
            <input type="number" class="form-control" id='hargajual' name='hargajual' placeholder="Type your phone number" required>
        </div>
          <div class="form-group">
              <label >Stok</label>
              <input type="number" class="form-control" id='stok' name='stok' placeholder="Type your phone number" required>
          </div>
          <div class="form-group">
              <label >Supplier</label>
              <select class="form-control" id='supplier_id' name='supplier_id'>
              <option value="">Choose</option>
              @foreach($sup as $s)
              <option value="{{ $s->id }}">{{ $s->nama_supplier }}</option>
              @endforeach
              </select>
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

@endsection