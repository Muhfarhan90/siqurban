<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Typestock;
use App\Utils\Datatable;
use Illuminate\Database\Console\Migrations\FreshCommand;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class TransactionController extends BaseController
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function transinindex()
    {
        return view('dashboard.transaction.transin');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function transoutindex()
    {
        return view('dashboard.transaction.transout');
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function createin()
    {
        $status = 'DEBIT';
        $typestocks = Typestock::select('id', 'name')->get();
        return view('dashboard.transaction.create', compact('status', 'typestocks'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function createout()
    {
        $status = 'KREDIT';
        $typestocks = Typestock::select('id', 'name')->get();
        return view('dashboard.transaction.create', compact('status', 'typestocks'));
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
            'typestock_id' => 'required',
            'qty' => 'required',
            'pjname' => 'required_if:status,KREDIT',
            'category' => 'required_if:status,KREDIT',
        ];

        $rulesMessages = [
            'required' => ':attribute Wajib diisi!',
        ];

        $attributes = [
            'status' => 'Status',
            'date' => 'Tanggal',
            'typestock_id' => 'Jenis Barang',
            'qty' => 'Jumlah',
            'pjname' => 'Nama Penanggung Jawab',
            'category' => 'Kategori',
        ];

        $this->validate($request, $rules, $rulesMessages, $attributes);

        $data = [
            'status' => $request->status,
            'date' => $request->date,
            'typestock_id' => $request->typestock_id,
            'qty' => $request->qty,
            'pjname' => $request->pjname,
            'category' => $request->category,
            'created_by' => 'Sistem Siqurban',
            'updated_by' => 'Sistem Siqurban',
            'is_active' => 1,
        ];

        Transaction::create($data);
        Alert::success('Sukses', 'Data Berhasil Ditambahkan!');
        if ($data['status'] == 'DEBIT') {
            return redirect()->route('transaction.transin');
        } else {
            return redirect()->route('transaction.transout');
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
        $typestocks = Typestock::select('id', 'name')->get();
        $transaction = Transaction::find($id);
        return view('dashboard.transaction.edit', compact('transaction', 'typestocks'));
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
        $transaction = Transaction::find($id);

        $rules = [
            'status' => 'required',
            'date' => 'required',
            'typestock_id' => 'required',
            'qty' => 'required',
            'pjname' => 'required_if:status,KREDIT',
            'category' => 'required_if:status,KREDIT',
        ];

        $rulesMessages = [
            'required' => ':attribute Wajib diisi!',
        ];

        $attributes = [
            'status' => 'Status',
            'date' => 'Tanggal',
            'typestock_id' => 'Jenis Barang',
            'qty' => 'Jumlah',
            'pjname' => 'Nama Penanggung Jawab',
            'category' => 'Kategori',
        ];

        $this->validate($request, $rules, $rulesMessages, $attributes);

        $data = [
            'status' => $request->status,
            'date' => $request->date,
            'typestock_id' => $request->typestock_id,
            'qty' => $request->qty,
            'pjname' => $request->pjname,
            'category' => $request->category,
            'created_by' => 'Sistem Siqurban',
            'updated_by' => 'Sistem Siqurban',
            'is_active' => 1,
        ];

        $transaction->update($data);
        Alert::success('Sukses', 'Data Berhasil Diubah!');
        if ($data['status'] == 'DEBIT') {
            return redirect()->route('transaction.transin');
        } else {
            return redirect()->route('transaction.transout');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroyin($id)
    {
        $transaction = Transaction::find($id);
        $data = [
            'updated_by' => auth()->user()->name,
            'is_active' => 0,
        ];
        $transaction->update($data);
        Alert::success('Sukses', 'Data Berhasil Dihapus!');
        return redirect()->route('transaction.transin');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroyout($id)
    {
        $transaction = Transaction::find($id);
        $data = [
            'updated_by' => auth()->user()->name,
            'is_active' => 0,
        ];
        $transaction->update($data);
        Alert::success('Sukses', 'Data Berhasil Dihapus!');
        return redirect()->route('transaction.transout');
    }

    /**
     * * Fungsi ini akan menampilkan datatable.
     *
     * @param Request $request
     * @return json
     */
    public function datatabletransin(Request $request)
    {
        $params = [
            "querymode" => 'model',
            "where" => [
                ['function' => 'where', 'column' => 'status', 'operator' => '=', 'value' => 'DEBIT']
            ],
            "with" => ['typestock'],
            "querytarget" => \App\Models\Transaction::class,
        ];
        $result = new Datatable($request, $params);

        return $result->getdatatable();
    }

    /**
     * * Fungsi ini akan menampilkan datatable.
     *
     * @param Request $request
     * @return json
     */
    public function datatabletransout(Request $request)
    {
        $params = [
            "querymode" => 'model',
            "where" => [['function' => 'where', 'column' => 'status', 'operator' => '=', 'value' => 'KREDIT']],
            "with" => ['typestock'],
            "querytarget" => \App\Models\Transaction::class,
        ];
        $result = new Datatable($request, $params);

        return $result->getdatatable();
    }

    public function stockcard()
    {
        $typestocks = Typestock::active()->select('id', 'name', 'qty')->get();

        foreach ($typestocks as $typestock) {
            $debit = Transaction::active()->where(['typestock_id' => $typestock->id, 'status' => 'DEBIT'])->sum('qty');
            $kredit = Transaction::active()->where(['typestock_id' => $typestock->id, 'status' => 'KREDIT'])->sum('qty');
            $datas[] = [
                'typename' => $typestock->name,
                'stockin' => $debit,
                'stockout' => $kredit,
                'stockopname' => $debit - $kredit
            ];
        }

        return view('dashboard.transaction.stockcard', compact('datas'));
    }

    public function stockcardprint()
    {
        $typestocks = Typestock::active()->select('id', 'name', 'qty', 'unit')->whereIn('id', [1, 2, 12])->get();
        $totalqty = 0;
        $totalkg = 0;
        foreach ($typestocks as $typestock) {
            $debit = Transaction::active()->where(['typestock_id' => $typestock->id, 'status' => 'DEBIT'])->sum('qty');
            // $kredit = Transaction::active()->where(['typestock_id'=>$typestock->id,'status'=>'KREDIT'])->sum('qty');
            $datas[] = [
                'typename' => $typestock->name,
                'total' => $debit,
                'qty' => $typestock->qty,
                'totalkg' => $debit * $typestock->qty,
                'unit' => ucwords($typestock->unit)
            ];
            $totalqty = $totalqty + $debit;
            $totalkg = $totalkg + ($debit * $typestock->qty);
        }



        $typestocksorgan = Typestock::active()->select('id', 'name', 'qty', 'unit')->whereNotIn('id', [1, 2, 12])->get();

        foreach ($typestocksorgan as $typestock) {
            $debit = Transaction::active()->where(['typestock_id' => $typestock->id, 'status' => 'DEBIT'])->sum('qty');
            // $kredit = Transaction::active()->where(['typestock_id'=>$typestock->id,'status'=>'KREDIT'])->sum('qty');
            $dataorgans[] = [
                'typename' => $typestock->name,
                'total' => $debit,
                'qty' => $typestock->qty,
                'totalkg' => $debit * $typestock->qty,
                'unit' => ucwords($typestock->unit)
            ];
        }


        return view('dashboard.documentprint.kartustok', compact('datas', 'dataorgans', 'totalqty', 'totalkg'));
    }
}
