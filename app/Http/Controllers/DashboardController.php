<?php

namespace App\Http\Controllers;

use App\Models\Donatur;
use App\Models\Employee;
use App\Models\Finance;
use Illuminate\Http\Request;

class DashboardController extends BaseController
{
    public function index()
    {
        $finance = Finance::active()->select()->where('status','DEBIT')->sum('nominal') - Finance::active()->select()->where('status','KREDIT')->sum('nominal');
        $employee = Employee::active()->count();
        $donatur = Donatur::active()->where('is_donate','1')->count();
        return view('dashboard.index',compact('finance','employee','donatur'));
    }
}
