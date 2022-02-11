<form role="form" method='POST' action="{{ url('suppliers/'.$data->id )}}" enctype="multipart/form-data">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
        <h4 class="modal-title">Edit Supplier</h4>
    </div>
    <div class="modal-body">
        @csrf
        @method('PUT')
        <div class="form-body">
            <div class="form-group">
                <label >Nama</label>
                <input type="text" class="form-control" id='nama' name='nama' placeholder="Type your name" value="{{$data->nama_supplier}}">
            </div>
            <div class="form-group">
                <label>Alamat</label>
                <textarea class="form-control" rows="3" id='alamat' name='alamat' placeholder="Type your address">{{$data->alamat_supplier}}</textarea>
            </div>
            <div class="form-group">
                <label >Telepon</label>
                <input type="number" class="form-control" id='telepon' name='telepon' placeholder="Type your phone number" value="{{$data->telepon_supplier}}">
            </div>
            <div class="form-group">
                <label>Image</label>
                <input type="file" value="" name="foto" class="form-control" id="foto" placeholder="Gambar" onchange="document.getElementById('e1output').src = window.URL.createObjectURL(this.files[0])">
            </div>
            <img id="e1output" src="{{asset('data_mekarsari/image/supplier/'.$data->foto_supplier)}}" width="200px" height="200px">
      </div>
    </div>
</div>
  <div class="modal-footer">
    <button type="submit" class="btn btn-info">Submit</button>
    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
  </div>
</form>