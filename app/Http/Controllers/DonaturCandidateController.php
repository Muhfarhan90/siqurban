<?php

namespace App\Http\Controllers;

use App\Models\Donatur;
use App\Models\Mtcounter;
use App\Utils\Datatable;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class DonaturCandidateController extends BaseController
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

        return view('dashboard.donaturcandidate.index',compact('filters'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('dashboard.donaturcandidate.create');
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
            'city' => ucfirst($request->city),
            'nohp' => $request->nohp,
            'created_by' => auth()->user()->name,
            'updated_by' => auth()->user()->name,
            'is_active' => 1,
        ];

        Donatur::create($data);
        Alert::success('Sukses', 'Data Berhasil Ditambahkan!');
        return redirect()->route('donaturcandidate.index');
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
        return view('dashboard.donaturcandidate.edit',compact('donatur'));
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
            'city' => ucfirst($request->city),
            'nohp' => $request->nohp,
            'updated_by' => auth()->user()->name,
            'is_active' => 1,
        ];

        $donatur->update($data);
        Alert::success('Sukses', 'Data Berhasil Diubah!');
        return redirect()->route('donaturcandidate.index');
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
        return redirect()->route('donaturcandidate.index');
    }

    
    /**
     * printenvelope
     *
     * @return void
     */
    public function printenvelope($id){
        $data = Donatur::find($id);
        return view('dashboard.documentprint.envelope',compact('data'));
    }

    /**
     * printpengantar
     *
     * @return void
     */
    public function printpengantar($id){
        $data = Donatur::find($id);
        $num = Mtcounter::select('id','value')->where('name','Nomor Surat')->first();
        $nomor = sprintf("%03d", $num->value);
        $count = Mtcounter::find($num->id);
        $count->update([
            'value' => $num->value +1
        ]);
        return view('dashboard.documentprint.pengantar3',compact('data','nomor'));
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
            "where" =>[['function' => 'where', 'column' => 'is_donate', 'operator' => '=', 'value' => '0']],
            "querytarget" => \App\Models\Donatur::class,
        ];
        $result = new Datatable($request,$params);
        
        return $result->getdatatable();
    }

    
}
