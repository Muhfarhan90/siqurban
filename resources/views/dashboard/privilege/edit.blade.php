@extends('dashboard.layouts.app')

@section('content')
<h5 class="">Ubah Privilege</h5>
<div class="row">
    <!-- Basic Layout -->
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <div class="col-md">
        <div class="card mb-4">
            <form action="{{route('privilege.update',$privilegegroup->id)}}" method="POST">
                @csrf
                @method('put')
            <div class="row p-3">
                <div class="col-2">
                    <label for="">Nama Privilege <span style="color: red">*</span></label>
                </div>
                <div class="col-8">
                <input type="text" name="name" id="name" value="{{$privilegegroup->name}}" class="form-control">
                </div>
            </div>
        </div>
            <div class="card mb-4">
            <h5 class="ps-3 pt-3">Privilage</h5>
            <div class="card-body table-responsive" style="margin-top: -40px">
                <table class="table" id="" width="100%">
                <thead>
                    <tr>
                        <th width="100px"></th>
                        <th>Access</th>
                       
                    </tr>
                </thead>
                <tbody>
                    @foreach ($privilege_lists as $privilege)
                    <tr>
                        <td>{{$privilege->name}}</td>
                        <td width="250" class="text-center">
                            <label class="custom-control custom-checkbox align-middle">
                                <input type="checkbox" name="privilege_ids[]" class="custom-control-input" value="{{$privilege->name}}" @if(in_array($privilege->name, $privilegegroup->privilege()->pluck('name')->toArray())) checked @endif>
                                <span class="custom-control-label"></span>
                            </label>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                </table>
            </div>
            <div class="row mt-4 pb-5">
                <div class="col-10"></div>
                <div class="col-1">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </div>
        </form>
      </div>
    </div>
</div>
    
@endsection


@section('js')
<script>
    $(document).ready(function () {
        $('#users-table').DataTable();
    });
    function deleteConfirm(){
            Swal.fire({
                title: 'Apakah Anda Yakin?',
                text: "Anda tidak bisa mengembalikan ini!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Hapus Data'
                }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire(
                    'Deleted!',
                    'Your file has been deleted.',
                    'success'
                    )
                }
            })
        }
</script>
    
@endsection