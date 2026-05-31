<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Utils\Datatable;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class EmployeeController extends BaseController
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $village = Employee::active()->groupby('village')->pluck('village');
        $rt = Employee::active()->groupby('rt')->pluck('rt');
        $rw = Employee::active()->groupby('rw')->pluck('rw');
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
        return view('dashboard.employee.index',compact('filters'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('dashboard.employee.create');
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
            'gender' => $request->gender,
            'created_by' => auth()->user()->name,
            'updated_by' => auth()->user()->name,
            'is_active' => 1,
        ];

        Employee::create($data);
        Alert::success('Sukses', 'Data Berhasil Ditambahkan!');
        return redirect()->route('employee.index');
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
        $employee = Employee::find($id);
        return view('dashboard.employee.edit',compact('employee'));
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
        $employee = Employee::find($id);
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
            'gender' => $request->gender,
            'created_by' => auth()->user()->name,
            'updated_by' => auth()->user()->name,
            'is_active' => 1,
        ];

        $employee->update($data);
        Alert::success('Sukses', 'Data Berhasil Diubah!');
        return redirect()->route('employee.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $donatur = Employee::find($id);
        $data = [
            'updated_by' => auth()->user()->name,
            'is_active' => 0,
        ];
        $donatur->update($data);
        Alert::success('Sukses', 'Data Berhasil Dihapus!');
        return redirect()->route('employee.index');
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
            "querytarget" => \App\Models\Employee::class,
        ];
        $result = new Datatable($request,$params);
        
        return $result->getdatatable();
    }
}
