<form role="form" method='POST' action="{{ url('user/'.$data->id )}}" enctype="multipart/form-data">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
        <h4 class="modal-title">Edit User</h4>
    </div>
    <div class="modal-body">
        @csrf
        @method('PUT')
        <div class="form-body">
            <div class="form-group">
                <label >Nama</label>
                <input type="text" class="form-control" id='name' name='name' placeholder="Type your name" value="{{$data->name}}">
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="text" class="form-control" id='email' name='email' placeholder="Type your email" value="{{$data->email}}">
            </div>
            <div class="form-group">
                <label >Password</label>
                <input type="password" class="form-control" id='passwordEdit' name='passwordEdit' placeholder="Type your name" value="">
            </div>
            <div class="form-group">
                <label >Konfirmasi Password</label>
                <input type="password" class="form-control" id='confirmpasswordEdit' name='confirmpasswordEdit' placeholder="Type your name" value="">
                <span id='messageEdit'></span>
            </div>
      </div>
    </div>
</div>
  <div class="modal-footer">
    <button type="submit" id="submitButton" class="btn btn-info">Submit</button>
    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
  </div>
</form>