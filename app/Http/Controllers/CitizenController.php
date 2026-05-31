<?php

namespace App\Http\Controllers;

use App\Models\Citizen;
use App\Utils\Datatable;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class CitizenController extends BaseController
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

        return view('dashboard.citizen.index',compact('filters'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('dashboard.citizen.create');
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
            'address' => 'required',
        ];

        $rulesMessages = [
            'required' => ':attribute Wajib diisi!',
        ];

        $attributes = [
            'name' => 'Nama',
            'address' => 'Alamat',
        ];

        $this->validate($request, $rules, $rulesMessages,$attributes);

        $data = [
            'name' => $request->name,
            'address' => $request->address,
            'rt' => $request->rt,
            'rw' => $request->rw,
            'village' => ucfirst($request->village),
            'created_by' => auth()->user()->name,
            'updated_by' => auth()->user()->name,
            'is_active' => 1,
        ];

        Citizen::create($data);
        Alert::success('Sukses', 'Data Berhasil Ditambahkan!');
        return redirect()->route('citizen.index');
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
        $citizen = Citizen::find($id);
        return view('dashboard.citizen.edit',compact('citizen'));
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
        $citizen = Citizen::find($id);
        $rules = [
            'name' => 'required',
            'address' => 'required',
        ];

        $rulesMessages = [
            'required' => ':attribute Wajib diisi!',
        ];

        $attributes = [
            'name' => 'Nama',
            'address' => 'Alamat',
        ];

        $this->validate($request, $rules, $rulesMessages,$attributes);

        $data = [
            'name' => $request->name,
            'address' => $request->address,
            'rt' => $request->rt,
            'rw' => $request->rw,
            'village' => ucfirst($request->village),
            'created_by' => auth()->user()->name,
            'updated_by' => auth()->user()->name,
            'is_active' => 1,
        ];

        $citizen->update($data);
        Alert::success('Sukses', 'Data Berhasil Diubah!');
        return redirect()->route('citizen.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $citizen = citizen::find($id);
        $data = [
            'updated_by' => auth()->user()->name,
            'is_active' => 0,
        ];
        $citizen->update($data);
        Alert::success('Sukses', 'Data Berhasil Dihapus!');
        return redirect()->route('citizen.index');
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
            "querytarget" => \App\Models\Citizen::class,
        ];
        $result = new Datatable($request,$params);
        
        return $result->getdatatable();
    }
}
