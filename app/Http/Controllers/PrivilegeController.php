<?php

namespace App\Http\Controllers;

use App\Models\Privilege;
use App\Models\PrivilegeGroup;
use App\Utils\Datatable;
use GlobalHelper;
use Illuminate\Http\Request;

class PrivilegeController extends BaseController
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        
        return view('dashboard.privilege.index');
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
        return view('dashboard.privilege.create',compact('privilegegroups','privilege_lists'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $rulesValidate = [
            'name'=>'required',
            'privilege_ids'=>'required',
        ];
        $rulesMessage = [
            "name.required" => 'Nama privilege wajib diisi',
            "privilege_ids.required" => 'Akses bleum ditentukan',
        ];
        $this->validate($request,$rulesValidate,$rulesMessage);

        $menu = new PrivilegeGroup();
        $menu->name = $request->name;
        $menu->save();
        $menu_id = $menu->id;

        for($i=0;$i<count($request->privilege_ids);$i++){
            $privilege = new Privilege();
            $privilege->name = $request->privilege_ids[$i]; 
            $privilege->privilegegroup_id = $menu_id;
            $privilege->save();   
        }

        alert('Sukses Ditambahkan','Privilege Berhasil Ditambahkan', 'success');
        return redirect()->route('privilege.index');

    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $privilegegroup = PrivilegeGroup::active()->where('id',$id)->first();
        $privilege_lists = Privilege::select('name')->active()->groupBy('name')->get();
        $privilege_group = Privilege::active()->where('privilegegroup_id',$id)->get();
        return view('dashboard.privilege.edit',compact('privilegegroup','privilege_lists','privilege_group'));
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
        $rules = [
            'name' => 'required',
        ];

        $rulesMessages = [
            'required' => 'Wajib diisi!'
        ];

        $this->validate($request, $rules, $rulesMessages);

        $privilege_group = PrivilegeGroup::find($id);
        
        $data = [
            "name" => $request->name,
            "is_active" => 1
        ];

        $privilege_group->update();

        $privilege_group->privilege()->whereNotIn('privilegegroup_id', $request->privilege_ids)->delete();
        $privilege_exists = $privilege_group->privilege()->whereIn('privilegegroup_id', $request->privilege_ids)->pluck('privilegegroup_id')->toArray();
        foreach ($request->privilege_ids as $privilege) {
            if (!in_array($privilege, $privilege_exists)) {
                $new_privilege = new Privilege();
                $new_privilege->name = $privilege;
                $new_privilege->privilegegroup_id = $id;
                $new_privilege->save(); 
            }
        }

        alert('Sukses Diubah','Privilege Berhasil Diubah', 'success');
        return redirect()->route('privilege.index');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $privilege = PrivilegeGroup::find($id);
        $privilege->is_active = 0;
        $response = $privilege->save();
        if($response){  
            $response = Privilege::active()->where('privilegegroup_id',$id)->update([
                'is_active' => 0
            ]);
            if($response){
                return GlobalHelper::httpResponse(true,200,'Privilege berhasil Dihapus');
            }else{
                $privilege->is_active = 1;
                $response = $privilege->save();
                return GlobalHelper::httpResponse(false,200,'Privilege gagal Dihapus');
            }
        }else{
            return GlobalHelper::httpResponse(false,200,'Privilege menu gagal Dihapus');
        }
    }

    public function datatable(Request $request)
    {
        $params = [
            "querymode" => 'model',
            "with" => ['privilege'],
            "querytarget" => \App\Models\PrivilegeGroup::class,
        ];
        $result = new Datatable($request,$params);
        
        return $result->getdatatable();
    }
}
