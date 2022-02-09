<form role="form" method='POST' action="{{ url('products/'.$data->id )}}" enctype="multipart/form-data">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
        <h4 class="modal-title">Edit Product</h4>
    </div>
    <div class="modal-body">
        @csrf
        @method('PUT')
        <div class="form-body">
            <div class="form-group">
                <label >Nama</label>
                <input type="text" class="form-control" id='nama' name='nama' placeholder="Type your name" value="{{$data->nama_produk}}">
            </div>
            <div class="form-group">
                <label>Harga Beli</label>
                <input type="number" class="form-control" id='hargabeli' name='hargabeli' placeholder="Type your phone number" value="{{$data->harga_produk_beli}}">
            </div>
            <div class="form-group">
                <label>Harga Jual</label>
                <input type="number" class="form-control" id='hargajual' name='hargajual' placeholder="Type your phone number" value="{{$data->harga_produk_jual}}">
            </div>
            <div class="form-group">
                <label >Stok</label>
                <input type="number" class="form-control" id='stok' name='stok' placeholder="Type your stock" value="{{$data->stok_produk}}">
            </div>
            <div class="form-group">
                <label >Supplier</label>
                <select class="form-control" id='supplier_id' name='supplier_id'>
                <option value="{{ $data->Supplier->id }}">{{ $data->Supplier->nama_supplier }}</option>
                @foreach($sup as $s)
                <option value="{{ $s->id }}">{{ $s->nama_supplier }}</option>
                @endforeach
                </select>
            </div>
            <div class="form-group">
                <label >Kategori</label>
                <select class="form-control" id='category_id' name='category_id'>
                <option value="{{ $data->Category->id }}">{{ $data->Category->nama_kategori }}</option>
                @foreach($cat as $c)
                <option value="{{ $c->id }}">{{ $c->nama_kategori }}</option>
                @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Image</label>
                <input type="file" value="" name="foto" class="form-control" id="foto" placeholder="Gambar" onchange="document.getElementById('e1output').src = window.URL.createObjectURL(this.files[0])">
            </div>
            <img id="e1output" src="{{asset('data_mekarsari/image/product/'.$data->foto_produk)}}" width="200px" height="200px">
      </div>
    </div>
</div>
  <div class="modal-footer">
    <button type="submit" class="btn btn-info">Submit</button>
    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
  </div>
</form>