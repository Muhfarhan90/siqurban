@extends('dashboard.master.app')

@section('content')

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Data Role</h3>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#">Role</a></li>
                        <li class="breadcrumb-item"><a href="#">Data</a></li>
                        </li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <section class="section">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between">
                    <h4 class="card-title">Data Role</h4>
                    <a href="{{route('role.create')}}" class="btn btn-primary" title="Tambah"> <i class="fa fa-plus-circle"></i> Tambah</a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped display" id="users-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Role</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($roles as $index => $role)     
                            <tr>
                                <td>{{$index+1}}</td>
                                <td>
                                    {{$role->name}}
                                </td>
                                <td>
                                    <a href="{{route('role.edit',$role->id)}}"  class="btn btn-sm bg-gradient btn-primary me-2" title="Ubah"><i class="fa fa-pencil align-bottom me-1"></i>Ubah</a>
                                    <button class="btn btn-sm bg-gradient btn-danger" onclick="return confirm(\'Anda yakin ingin menghapus data ini?\')" title="Hapus"><i class="fa fa-trash"></i>Hapus</button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                      </table>
                </div>
            </div>
        </div>
    </section>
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