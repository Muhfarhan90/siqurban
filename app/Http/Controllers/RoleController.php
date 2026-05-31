<?php

namespace App\Http\Controllers;

use App\Models\Privilege;
use App\Models\PrivilegeGroup;
use App\Models\Role;
use App\Models\RolePrivilege;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class RoleController extends BaseController
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $roles = Role::active()->get();
        // return $roles;
        return view('dashboard.role.index',compact('roles'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $privilegegroups = PrivilegeGroup::active()->get();
        $privilege_lists = Privilege::select('name')->active()->groupBy('name')->get();
        return view('dashboard.role.create',compact('privilege_lists','privilegegroups'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if (!auth()->user()->can('Add Role')) return view('403');

        $rules = [
            'name' => 'required'
        ];

        $rulesMessages = [
            'required' => 'Wajib diisi!'
        ];

        $this->validate($request, $rules, $rulesMessages);

        $data = [
            'name' => $request->name,
            'is_active' => 1
        ];
        $role = Role::create($data);

        foreach ($request->privilege_ids as $privilege) {
            $data_privilege = [
                'role_id' => $role->id,
                'privilege_id' => $privilege,
            ];
            RolePrivilege::create($data_privilege);
        }

        Alert::success('Sukses', 'Data berhasil disimpan!');
        return redirect()->route('role.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $role = Role::find($id);
        $privilegegroups = PrivilegeGroup::active()->get();
        $privilege_lists = Privilege::select('name')->active()->groupBy('name')->get();

        return view('dashboard.role.edit',compact('role','privilege_lists','privilegegroups'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        if (!auth()->user()->can('Edit Role')) return view('403');

        $rules = [
            'name' => 'required',
        ];

        $rulesMessages = [
            'required' => 'Wajib diisi!'
        ];

        $this->validate($request, $rules, $rulesMessages);

        $role = Role::find($id);

        $data = [
            'name' => $request->name,
            'is_active' => 1,
        ];
        $role->update($data);

        $role->role_privilege()->whereNotIn('privilege_id', $request->privilege_ids)->delete();
        $privilege_exists = $role->role_privilege()->whereIn('privilege_id', $request->privilege_ids)->pluck('privilege_id')->toArray();

        foreach ($request->privilege_ids as $privilege) {
            if (!in_array($privilege, $privilege_exists)) {
                $data_privilege = [
                    'role_id' => $role->id,
                    'privilege_id' => $privilege,
                ];
                RolePrivilege::create($data_privilege);
            }
        }

        Alert::success('Sukses', 'Data berhasil diubah!');
        return redirect()->route('role.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
