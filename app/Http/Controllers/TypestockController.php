<?php

namespace App\Http\Controllers;

use App\Models\Typestock;
use App\Utils\Datatable;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class TypestockController extends BaseController
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('dashboard.typestock.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('dashboard.typestock.create');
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
            'qty' => 'required',
            'unit' => 'required',
        ];

        $rulesMessages = [
            'required' => ':attribute Wajib diisi!',
        ];

        $attributes = [
            'name' => 'Nama',
            'qty' => 'Nilai',
            'unit' => 'Nama Satuan',
        ];

        $this->validate($request, $rules, $rulesMessages,$attributes);

        $data = [
            'name' => $request->name,
            'qty' => $request->qty,
            'unit' => $request->unit,
            'updated_by' => 'Sistem Siqurban',
            'is_active' => 1,
        ];

        Typestock::create($data);
        Alert::success('Sukses', 'Data Berhasil Ditambahkan!');
        return redirect()->route('typestock.index');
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
        $data = Typestock::find($id);
        return view('dashboard.typestock.edit',compact('data'));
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
        $typestock = Typestock::find($id);
        $rules = [
            'name' => 'required',
            'qty' => 'required',
            'unit' => 'required',
        ];

        $rulesMessages = [
            'required' => ':attribute Wajib diisi!',
        ];

        $attributes = [
            'name' => 'Nama',
            'qty' => 'Nilai',
            'unit' => 'Nama Satuan',
        ];

        $this->validate($request, $rules, $rulesMessages,$attributes);

        $data = [
            'name' => $request->name,
            'qty' => $request->qty,
            'unit' => $request->unit,
            'updated_by' => 'Sistem Siqurban',
            'is_active' => 1,
        ];

        $typestock->update($data);
        Alert::success('Sukses', 'Data Berhasil Diubah!');
        return redirect()->route('typestock.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $typestock = Typestock::find($id);

        $data = [
            'updated_by' => 'Sistem Siqurban',
            'is_active' => 0,
        ];

        $typestock->update($data);
        Alert::success('Sukses', 'Data Berhasil Diubah!');
        return redirect()->route('typestock.index');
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
            "querytarget" => \App\Models\Typestock::class,
        ];
        $result = new Datatable($request,$params);
        
        return $result->getdatatable();
    }
}
