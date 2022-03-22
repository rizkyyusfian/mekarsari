<form role="form" method='POST' action="{{ url('categories/'.$data->id )}}" enctype="multipart/form-data">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
        <h4 class="modal-title">Edit Category</h4>
    </div>
    <div class="modal-body">
        @csrf
        @method('PUT')
        <div class="form-body">
            <div class="form-group">
                <label >Nama</label>
                <input type="text" class="form-control" id='nama' name='nama' placeholder="Type your name" value="{{$data->nama_kategori}}">
            </div>
            <div class="form-group">
                <label>Image</label>
                <input type="file" value="" name="foto" class="form-control" id="foto" placeholder="Gambar" onchange="document.getElementById('e1output').src = window.URL.createObjectURL(this.files[0])">
            </div>
            <img id="e1output" src="{{asset('data_mekarsari/image/category/'.$data->foto_kategori)}}" width="200px" height="200px">
      </div>
    </div>
</div>
  <div class="modal-footer">
    <button type="submit" class="btn btn-info">Submit</button>
    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
  </div>
</form>