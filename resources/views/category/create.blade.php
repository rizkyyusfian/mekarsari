@extends('layoutsbackend.sbadmin2')

@section('content')
<h1 class="h3 mb-2 text-gray-800">CATEGORY</h1>

<form role="form" method="POST" action="{{ url('categories') }}" enctype="multipart/form-data">
  @csrf
  <div class="form-body">
    <div class="form-group">
      <label >Nama</label>
      <input type="text" class="form-control" id='nama' name='nama' placeholder="Type your name" required>
    </div>
    <div class="form-group">
      <label>Foto</label>
      <input type="file" value="" name="foto" class="form-control" id="foto" placeholder="Gambar" onchange="document.getElementById('output').src = window.URL.createObjectURL(this.files[0])" required>
    </div>
    <img id="output" src="" width="200px" height="200px">
  </div>
  <br>
  <div class="form-actions">
    <button type="submit" class="btn btn-info">Submit</button>
   <a href="{{ url('categories') }}" class="btn btn-warning">Cancel</a>
  </div>
</form>

@endsection