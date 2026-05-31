@extends('dashboard.master.app')

@section('content')
<h5 class="">Ubah Role</h5>
<div class="row">
    <!-- Basic Layout -->
    <div class="col-md">
        <div class="card mb-4">
            <form action="{{route('role.update',$role->id)}}" method="POST">
                @csrf
                @method('put')
            <div class="row p-3">
                <div class="col-2">
                    <label for="">Nama Role <span style="color: red">*</span></label>
                </div>
                <div class="col-8">
                <input type="text" name="name" id="name" value="{{$role->name}}" class="form-control">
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
                        @foreach ($privilege_lists as $privilege)     
                        <th>{{$privilege->name}}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($privilegegroups as $index => $privilegegroup)
                        <tr>
                            <th class="align-middle">{{ $privilegegroup->name }}</th>
                            @foreach ($privilege_lists as $privilege2)
                                <td width="250" class="text-center">
                                @foreach ($privilegegroup->privilege as $privilege)
                                    @if ($privilege->name == $privilege2->name)
                                        <label class="custom-control custom-checkbox align-middle">
                                            <input type="checkbox" name="privilege_ids[]" class="custom-control-input" value="{{ $privilege->id }}" @if(in_array($privilege->id, $role->role_privilege()->pluck('privilege_id')->toArray())) checked @endif>
                                            <span class="custom-control-label"></span>
                                        </label>
                                    @break
                                    @endif
                                @endforeach
                                </td>
                            @endforeach
                            <th class="align-middle">{{ $privilegegroup->name }}</th>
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