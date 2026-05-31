<?php

namespace App\Http\Controllers;

use App\Models\Citizen;
use App\Models\CitizenGroup;
use App\Models\Employee;
use App\Utils\Datatable;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class CitizengroupController extends BaseController
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $village = Citizen::active()->groupby('village')->pluck('village');
        $rt = Citizen::active()->groupby('rt')->pluck('rt');
        $rw = Citizen::active()->groupby('rw')->pluck('rw');
        $filters = json_decode(json_encode([
            [
                'label' => 'Kelurahan',
                'column' => 'village',
                'type' => 'array',
                'operator' => '=',
                'data' => $village,
                'func' => 'where'
            ],
            [
                'label' => 'RT',
                'column' => 'rt',
                'type' => 'array',
                'operator' => '=',
                'data' => $rt,
                'func' => 'where'
            ],
            [
                'label' => 'RW',
                'column' => 'rw',
                'type' => 'array',
                'operator' => '=',
                'data' => $rw,
                'func' => 'where'
            ],
        ]));

        return view('dashboard.citizengroup.index',compact('filters'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('dashboard.citizengroup.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $rules = [
            'name' => 'required',
            'vilage' => 'required',
        ];

        $rulesMessages = [
            'required' => ':attribute Wajib diisi!',
        ];

        $attributes = [
            'name' => 'Nama',
            'vilage' => 'Kelurahan',
        ];

        $this->validate($request, $rules, $rulesMessages,$attributes);

        $data = [
            'pjname' => $request->name,
            'rt' => $request->rt,
            'rw' => $request->rw,
            'vilage' => ucfirst($request->vilage),
            'created_by' => auth()->user()->name,
            'updated_by' => auth()->user()->name,
            'is_active' => 1,
        ];

        CitizenGroup::create($data);
        Alert::success('Sukses', 'Data Berhasil Ditambahkan!');
        return redirect()->route('citizengroup.index');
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
        $citizengroup = CitizenGroup::find($id);
        return view('dashboard.citizengroup.edit',compact('citizengroup'));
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
        $citizengroup = CitizenGroup::find($id);
        $rules = [
            'name' => 'required',
            'vilage' => 'required',
        ];

        $rulesMessages = [
            'required' => ':attribute Wajib diisi!',
        ];

        $attributes = [
            'name' => 'Nama',
            'vilage' => 'Kelurahan',
        ];

        $this->validate($request, $rules, $rulesMessages,$attributes);

        $data = [
            'pjname' => $request->name,
            'rt' => $request->rt,
            'rw' => $request->rw,
            'vilage' => ucfirst($request->vilage),
            'updated_by' => auth()->user()->name,
            'is_active' => 1,
        ];

        $citizengroup->update($data);
        Alert::success('Sukses', 'Data Berhasil Diubah!');
        return redirect()->route('citizengroup.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $citizengroup = CitizenGroup::find($id);
        
        $data = [
            'updated_by' => auth()->user()->name,
            'is_active' => 0,
        ];

        $citizengroup->update($data);
        Alert::success('Sukses', 'Data Berhasil Dihapus!');
        return redirect()->route('citizengroup.index');
    }

    public function showdatawarga($id){
        $citizengroup = CitizenGroup::find($id);
        
        if(strtolower($citizengroup->vilage) == 'tenaga kerja'){
            $datas = Employee::active()->select()->get();
            $count = Employee::active()->count();
            $citizengroup->update(['total' => $count]);
            $datatype = 'Tenaga';
        }else{
            $datas = Citizen::active()->select();
            if($citizengroup->rt){
                $datas->where('rt','=',$citizengroup->rt);
            }
            
            if($citizengroup->rw){
                $datas->Where('rw','=',$citizengroup->rw);
            }
            
            if($citizengroup->vilage){
                $datas->Where('village','=',$citizengroup->vilage);
            }
            
            $count = $datas->count();
            $citizengroup->update(['total' => $count]);
            $datas = $datas->get();
            $datatype = 'Warga';
        }
        
        return view('dashboard.documentprint.datawarga',compact('datas','citizengroup','datatype'));
    }

    /**
     * * Fungsi ini akan menampilkan datatable.
     *
     * @param Request $request
     * @return json
     */
    public function datatable(Request $request){
        $params = [
            "querymode" => 'model',
            "querytarget" => \App\Models\CitizenGroup::class,
        ];
        $result = new Datatable($request,$params);
        
        return $result->getdatatable();
    }
}
