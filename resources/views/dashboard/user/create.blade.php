@extends('dashboard.master.app')

@section('content')
<div class="row">
  <!-- Basic Layout -->
  <div class="col-xxl">
    <div class="card mb-4">
      <div class="card-header d-flex align-items-center justify-content-between">
          <h5 class="">Tambah Data User</h5>
        </div>
        <div class="card-body">
          <form action="{{route('user.store')}}" method="POST">
            @csrf
            <div class="row mb-3">
                <label class="col-sm-2 col-form-label" for="basic-default-phone">Nama Lengkap</label>
                <div class="col-sm-10">
                    <input type="text" name="fullname" id="fullname" class="form-control" required>
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-2 col-form-label" for="basic-default-phone">Username</label>
                <div class="col-sm-10">
                    <input type="text" name="username" id="username" class="form-control" placeholder="Username" required>
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-2 col-form-label" for="basic-default-phone">Level</label>
                <div class="col-sm-10">
                    <select name="level" id="level" class="form-control">
                        <option value="" selected disabled>Pilih Level</option>
                        @foreach ($roles as $role)
                        <option value="{{$role->id}}" >{{$role->name}}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="row justify-content-end">
              <div class="col-sm-10">
                <button type="submit" class="btn btn-primary">Kirim</button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
    
</div>

    
@endsection