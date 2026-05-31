<?php

namespace App\Http\Controllers;

use App\Models\Donatur;
use App\Models\Mtcounter;
use App\Utils\Datatable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class DonaturController extends BaseController
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $village = Donatur::active()->groupby('village')->pluck('village');
        $rt = Donatur::active()->groupby('rt')->pluck('rt');
        $rw = Donatur::active()->groupby('rw')->pluck('rw');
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

        return view('dashboard.donatur.index', compact('filters'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $cowfams = Donatur::select('id', 'name')->where('is_cow', 1)->get();
        return view('dashboard.donatur.create', compact('cowfams'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $cownumber = Donatur::active()->whereNotNull('cownumber')->max('cownumber');
        if ($cownumber === null) {
            $cownumber = 1;
            $countcownumber = 0;
        } else {
            $countcownumber = Donatur::active()->where('is_cowcollect', 1)->where('cownumber', $cownumber)->count();
        }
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

        $this->validate($request, $rules, $rulesMessages, $attributes);

        $data = [
            'name' => $request->name,
            'address' => $request->address,
            'rt' => $request->rt,
            'rw' => $request->rw,
            'village' => ucfirst($request->village),
            'city' => ucfirst($request->city),
            'nohp' => $request->nohp,
            'is_donate' => 1,
            'qty' => $request->qty,
            'cowgroup' => $request->qurbantype == 'cowgroup' ? $request->cowgroup : null,
            'cownumber' => null,
            'money' => $request->nominal,
            'created_by' => auth()->user()->name,
            'updated_by' => auth()->user()->name,
            'is_active' => 1,
        ];

        if ($request->qurbantype == 'money') {
            $data['is_money'] = 1;
        } else if ($request->qurbantype == 'cow') {
            $data['is_cow'] = 1;
        } else if ($request->qurbantype == 'cowcollect') {
            $data['is_cowcollect'] = 1;
            if ($countcownumber < 7) {
                $data['cownumber'] = $cownumber;
            } else {
                $data['cownumber'] = $cownumber + 1;
            }
        } else if ($request->qurbantype == 'goat') {
            $data['is_goat'] = 1;
        } else if ($request->qurbantype == 'aqiqah') {
            $data['is_aqiqah'] = 1;
        }

        Donatur::create($data);
        Alert::success('Sukses', 'Data Berhasil Ditambahkan!');
        return redirect()->route('donatur.index');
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
        $donatur = Donatur::find($id);
        $cowfams = Donatur::select('id', 'name')->where('is_cow', 1)->get();
        return view('dashboard.donatur.edit', compact('cowfams', 'donatur'));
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
        $donatur = Donatur::find($id);
        $cownumber = Donatur::active()->whereNotNull('cownumber')->max('cownumber');
        if ($cownumber === null) {
            $cownumber = 1;
            $countcownumber = 0;
        } else {
            $countcownumber = Donatur::active()->where('is_cowcollect', 1)->where('cownumber', $cownumber)->count();
        }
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

        $this->validate($request, $rules, $rulesMessages, $attributes);

        $data = [
            'name' => $request->name,
            'address' => $request->address,
            'rt' => $request->rt,
            'rw' => $request->rw,
            'village' => ucfirst($request->village),
            'city' => ucfirst($request->city),
            'nohp' => $request->nohp,
            'is_donate' => 1,
            'qty' => $request->qty,
            'cowgroup' => $request->qurbantype == 'cowgroup' ? $request->cowgroup : null,
            'cownumber' => null,
            'money' => $request->nominal,
            'updated_by' => auth()->user()->name,
            'is_active' => 1,
        ];

        if ($request->qurbantype == 'money') {
            $data['is_aqiqah'] = 0;
            $data['is_money'] = 1;
            $data['is_cow'] = 0;
            $data['is_cowcollect'] = 0;
            $data['is_goat'] = 0;
        } else if ($request->qurbantype == 'cow') {
            $data['is_aqiqah'] = 0;
            $data['is_money'] = 0;
            $data['is_cow'] = 1;
            $data['is_cowcollect'] = 0;
            $data['is_goat'] = 0;
        } else if ($request->qurbantype == 'cowcollect') {
            $data['is_aqiqah'] = 0;
            $data['is_money'] = 0;
            $data['is_cow'] = 0;
            $data['is_cowcollect'] = 1;
            $data['is_goat'] = 0;
            if ($countcownumber < 7) {
                $data['cownumber'] = $cownumber;
            } else {
                $data['cownumber'] = $cownumber + 1;
            }
        } else if ($request->qurbantype == 'goat') {
            $data['is_money'] = 0;
            $data['is_cow'] = 0;
            $data['is_cowcollect'] = 0;
            $data['is_goat'] = 1;
            $data['is_aqiqah'] = 0;
        } else if ($request->qurbantype == 'aqiqah') {
            $data['is_money'] = 0;
            $data['is_cow'] = 0;
            $data['is_cowcollect'] = 0;
            $data['is_goat'] = 0;
            $data['is_aqiqah'] = 1;
        }

        $donatur->update($data);
        Alert::success('Sukses', 'Data Berhasil Diubah!');
        return redirect()->route('donatur.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $donatur = Donatur::find($id);
        $data = [
            'updated_by' => auth()->user()->name,
            'is_active' => 0,
        ];
        $donatur->update($data);
        Alert::success('Sukses', 'Data Berhasil Dihapus!');
        return redirect()->route('donatur.index');
    }

    public function showtandaterima($id)
    {
        $donatur = Donatur::find($id);
        return view('dashboard.documentprint.tandaterimadaging', compact('donatur'));
    }

    public function showucapanterimakasih($id)
    {
        $data = Donatur::find($id);
        $num = Mtcounter::select('id', 'value')->where('name', 'Nomor Surat')->first();
        $nomor = sprintf("%03d", $num->value);
        $count = Mtcounter::find($num->id);
        $count->update([
            'value' => $num->value + 1
        ]);
        return view('dashboard.documentprint.ucapanterimakasih', compact('data', 'nomor'));
    }

    public function showdatadonatur()
    {
        $numcows =  Donatur::active()->whereNotNull('cownumber')->groupby('cownumber')->pluck('cownumber');
        $cownames =  Donatur::active()->select('id', 'name')->where('is_cow', 1)->get();
        
        foreach ($numcows as $key => $numcow) {
            $datas[] = [
                'numcow' => 'Kolektif ' . $numcow,
                'is_cowcollect' => 1,
                'is_cow' => 0,
                'is_goat' => 0,
                'is_money' => 0,
                'is_aqiqah' => 0,
                'donaturs' => Donatur::active()->where('is_donate', 1)->where('is_cowcollect', 1)->where('cownumber', $numcow)->get(),
            ];
        }
        // dd($datas);
        foreach ($cownames as $cowname) {
            $datas[] = [
                'numcow' => $cowname->name,
                'is_cowcollect' => 0,
                'is_cow' => 1,
                'is_goat' => 0,
                'is_money' => 0,
                'is_aqiqah' => 0,
                'donaturs' => Donatur::active()->where('is_donate', 1)->where('cowgroup', $cowname->id)->get(),
            ];
        }

        $datas[] = [
            'numcow' => 'Kambing',
            'is_cowcollect' => 0,
            'is_cow' => 0,
            'is_goat' => 1,
            'is_aqiqah' => 0,
            'is_money' => 0,
            'donaturs' => Donatur::active()->where('is_donate', 1)->where('is_goat', 1)->get(),
        ];

        $datas[] = [
            'numcow' => 'Kambing Aqiqah',
            'is_cowcollect' => 0,
            'is_cow' => 0,
            'is_goat' => 0,
            'is_aqiqah' => 1,
            'is_money' => 0,
            'donaturs' => Donatur::active()->where('is_donate', 1)->where('is_aqiqah', 1)->get(),
        ];

        $datas[] = [
            'numcow' => 'Shodaqoh',
            'is_aqiqah' => 0,
            'is_cowcollect' => 0,
            'is_cow' => 0,
            'is_goat' => 0,
            'is_money' => 1,
            'donaturs' => Donatur::active()->where('is_donate', 1)->where('is_money', 1)->get(),
        ];

        return view('dashboard.documentprint.datapequrban', compact('datas'));
    }

    /**
     * * Fungsi ini akan menampilkan datatable.
     *
     * @param Request $request
     * @return json
     */
    public function datatable(Request $request)
    {
        $params = [
            "querymode" => 'model',
            "where" => [['function' => 'where', 'column' => 'is_donate', 'operator' => '=', 'value' => '1']],
            "querytarget" => \App\Models\Donatur::class,
        ];
        $result = new Datatable($request, $params);

        return $result->getdatatable();
    }
}
