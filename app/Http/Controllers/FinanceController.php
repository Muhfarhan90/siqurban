<?php

namespace App\Http\Controllers;

use App\Models\Finance;
use App\Utils\Datatable;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class FinanceController extends BaseController
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function incomeindex()
    {
        return view('dashboard.finance.income');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function outcomeindex()
    {
        return view('dashboard.finance.outcome');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function createin()
    {
        $status = 'DEBIT';
        return view('dashboard.finance.create',compact('status'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function createout()
    {
        $status = 'KREDIT';
        return view('dashboard.finance.create',compact('status'));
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
            'status' => 'required',
            'date' => 'required',
            'nominal' => 'required',
            'description' => 'required',
        ];

        $rulesMessages = [
            'required' => ':attribute Wajib diisi!',
        ];

        $attributes = [
            'status' => 'Status',
            'date' => 'Tanggal',
            'nominal' => 'Nominal',
            'description' => 'Keterangan',
        ];

        $this->validate($request, $rules, $rulesMessages,$attributes);

        $data = [
            'status' => $request->status,
            'date' => $request->date,
            'nominal' => $request->nominal,
            'description' => $request->description,
            'created_by' => 'Sistem Siqurban',
            'updated_by' => 'Sistem Siqurban',
            'is_active' => 1,
        ];

        Finance::create($data);
        Alert::success('Sukses', 'Data Berhasil Ditambahkan!');
        if($data['status'] == 'DEBIT'){
            return redirect()->route('finance.incomeindex');
        }else{
            return redirect()->route('finance.outcomeindex');
        }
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
        $data = Finance::find($id);
        return view('dashboard.finance.edit',compact('data'));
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
        $finance = Finance::find($id);
        $rules = [
            'status' => 'required',
            'date' => 'required',
            'nominal' => 'required',
            'description' => 'required',
        ];

        $rulesMessages = [
            'required' => ':attribute Wajib diisi!',
        ];

        $attributes = [
            'status' => 'Status',
            'date' => 'Tanggal',
            'nominal' => 'Nominal',
            'description' => 'Keterangan',
        ];

        $this->validate($request, $rules, $rulesMessages,$attributes);

        $data = [
            'status' => $request->status,
            'date' => $request->date,
            'nominal' => $request->nominal,
            'description' => $request->description,
            'updated_by' => 'Sistem Siqurban',
            'is_active' => 1,
        ];

        $finance->update($data);
        Alert::success('Sukses', 'Data Berhasil Diubah!');
        if($data['status'] == 'DEBIT'){
            return redirect()->route('finance.incomeindex');
        }else{
            return redirect()->route('finance.outcomeindex');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $finance = Finance::find($id);
        
        $data = [
            'updated_by' => 'Sistem Siqurban',
            'is_active' => 0,
        ];

        $finance->update($data);
        Alert::success('Sukses', 'Data Berhasil Dihapus!');
        if($finance->status == 'DEBIT'){
            return redirect()->route('finance.incomeindex');
        }else{
            return redirect()->route('finance.outcomeindex');
        }
    }

    /**
     * * Fungsi ini akan menampilkan datatable.
     *
     * @param Request $request
     * @return json
     */
    public function datatableincome(Request $request){
        $params = [
            "querymode" => 'model',
            "where" =>[['function' => 'where', 'column' => 'status', 'operator' => '=', 'value' => 'DEBIT']],
            "querytarget" => \App\Models\Finance::class,
        ];
        $result = new Datatable($request,$params);
        
        return $result->getdatatable();
    }

    /**
     * * Fungsi ini akan menampilkan datatable.
     *
     * @param Request $request
     * @return json
     */
    public function datatableoutcome(Request $request){
        $params = [
            "querymode" => 'model',
            "where" =>[['function' => 'where', 'column' => 'status', 'operator' => '=', 'value' => 'KREDIT']],
            "querytarget" => \App\Models\Finance::class,
        ];
        $result = new Datatable($request,$params);
        
        return $result->getdatatable();
    }

    public function showreportfinance(){
        $income = Finance::active()->where('status','DEBIT')->get();
        $outcome = Finance::active()->where('status','KREDIT')->get();
        $incometotal = Finance::active()->select()->where('status','DEBIT')->sum('nominal');
        $outcometotal = Finance::active()->select()->where('status','KREDIT')->sum('nominal');
        $saldo = $incometotal - $outcometotal;
        
        return view('dashboard.documentprint.keuangan', compact('income','outcome','saldo','incometotal','outcometotal'));
    }
}
