<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use App\Utils\Datatable;
use GlobalHelper;
use Illuminate\Http\Request;

class UserController extends BaseController
{
    public function index()
    {   
        $users = User::active()->select('users.*','role.name as role_name')
                              ->leftjoin('role','role.id','=','users.role_id')
                              ->get(); 

        $filters = json_decode(json_encode([
            [
                'label' => 'Level',
                'column' => 'role_id',
                'type' => 'object',
                'data' => Role::active()->get()
            ],
        ]));

       return view('dashboard.user.index',compact('users','filters'));
    }

    public function create(){
        $roles = Role::active()->get();
        return view('dashboard.user.create',compact('roles'));
    }

    public function store(Request $request){
        if (!(auth()->user()->can('Add User') || auth()->user()->can('Add_Own User'))) return view('dashboard.errors.403');
        $data = [
            "name" => $request->fullname,
            "username" => $request->username,
            "password" => bcrypt('123456'),
            "role_id" => $request->level
        ];

        User::create($data);
        alert('User Ditambahkan','Data user berhasil ditambahkan','success');
        return redirect()->route('user.index');
    }

    public function edit($user_id){
        $user = User::find($user_id);
        $roles = Role::active()->get();
        return view('dashboard.user.edit',compact('user','roles'));
    }

    public function update(Request $request,$user_id){
        $user = User::find($user_id);
        $user->name = $request->fullname;
        $user->role_id = $request->role_id;
        $user->save();
        alert('Berhasil Diubah','Data user berhasil diubah','success');
        return redirect()->route('user.index');
    }

    public function destroy($id)
    {
        $data = [
            'is_active' => 0
        ];

        $response = User::active()->where('id',$id)->update($data);
        if($response){
            return GlobalHelper::httpResponse(true,'200','Berhasil Dihapus');
        }else{
            return GlobalHelper::httpResponse(false,'502','gagal Dihapus');
        }
    }

    public function userAll($action){
        $users = User::select('users.id','users.name as name','users.email','users.photo','role.name as role_name')
                            ->leftjoin('role','role.id','=','users.role_id')
                            ->where('is_banned',0)
                            ->get();
        $act = $action;
        return view('dashboard.user.userAll',compact('users','act'));
    }

    // Custom Function

    public function datatable(Request $request)
    {
        $params = [
            "querymode" => 'model',
            "with" => ['role'],
            "querytarget" => \App\Models\User::class,
        ];
        $result = new Datatable($request,$params);
        
        return $result->getdatatable();
    }
}
