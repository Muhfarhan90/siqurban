@extends('dashboard.master.app')

@section('content')
<div class="row">
  <!-- Basic Layout -->
  <div class="col-xxl">
    <div class="card mb-4">
      <div class="card-header d-flex align-items-center justify-content-between">
          <h5 class="">Edit Data User</h5>
        </div>
        <div class="card-body">
          <form action="{{route('user.update',$user->id)}}" method="POST">
            @csrf
            @method('put')
            <div class="row mb-3">
                <label class="col-sm-2 col-form-label" for="basic-default-phone">Nama Lengkap</label>
                <div class="col-sm-10">
                    <input type="text" name="fullname" id="fullname" class="form-control" value="{{$user->name}}" required>
                </div>
            </div>
            <div class="row mb-3">
              <label class="col-sm-2 col-form-label" for="basic-default-phone">Username</label>
              <div class="col-sm-10">
                  <input type="text" name="username" id="username" class="form-control" placeholder="Username" value="{{$user->username}}" required>
              </div>
          </div>
            
            <div class="row mb-3">
                <label class="col-sm-2 col-form-label" for="basic-default-phone">Level</label>
                <div class="col-sm-10">
                    <select name="role_id" id="role_id" class="form-control">
                        <option value="">Pilih Level</option>
                        <option value="1"  @if($user->role_id == 1) selected @endif>Super Administrator</option>
                        <option value="2" @if($user->role_id == 2) selected @endif >Administrator</option>
                        <option value="3"  @if($user->role_id == 3) selected @endif>Petugas</option>
                    </select>
                </div>
            </div>
            
            <div class="row justify-content-end">
              <div class="col-sm-10">
                <button type="submit" class="btn btn-primary">Ubah</button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
    
</div>

    
@endsection
