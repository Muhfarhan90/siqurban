<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommitteeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Auth::routes();

Route::group(['middleware' => 'guest'], function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::post('/login', [LoginController::class, 'login'])->name('login');
    // Route::get('/login', [AuthController::class, 'login'])->name('login');
});


Route::group(['middleware' => 'auth'], function () {

    Route::group(['prefix' => 'dashboard'], function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('index');

        Route::resource('committee', 'CommitteeController');

        Route::resource('citizen', 'CitizenController');
        Route::group(['prefix' => 'citizen', 'as' => 'citizen.'], function () {
            Route::get('document/print/{id}/datawarga', 'CitizenController@showdatawarga')->name('showdatawarga');
            Route::post('datatable/api', 'CitizenController@datatable')->name('datatable');
        });

        Route::resource('citizengroup', 'CitizengroupController');
        Route::group(['prefix' => 'citizengroup', 'as' => 'citizengroup.'], function () {
            Route::get('document/print/{id}/datawarga', 'CitizengroupController@showdatawarga')->name('showdatawarga');
            Route::post('datatable/api', 'CitizengroupController@datatable')->name('datatable');
        });

        Route::resource('typestock', 'TypestockController');
        Route::group(['prefix' => 'typestock', 'as' => 'typestock.'], function () {
            Route::post('datatable/api', 'TypestockController@datatable')->name('datatable');
        });

        Route::resource('transaction', 'TransactionController');
        Route::group(['prefix' => 'transaction', 'as' => 'transaction.'], function () {
            Route::get('create/in', 'TransactionController@createin')->name('createin');
            Route::get('create/out', 'TransactionController@createout')->name('createout');
            Route::get('transin/index', 'TransactionController@transinindex')->name('transin');
            Route::get('transout/index', 'TransactionController@transoutindex')->name('transout');
            Route::delete('transout/destroyout/{id}', 'TransactionController@destroyout')->name('destroyout');
            Route::delete('transout/destroyin/{id}', 'TransactionController@destroyin')->name('destroyin');
            Route::get('stockcard/index', 'TransactionController@stockcard')->name('stockcard');
            Route::get('stockcard/index/print', 'TransactionController@stockcardprint')->name('stockcardprint');
            Route::post('datatable/api/in', 'TransactionController@datatabletransin')->name('datatabletransin');
            Route::post('datatable/api/out', 'TransactionController@datatabletransout')->name('datatabletransout');
        });

        Route::resource('finance', 'FinanceController');
        Route::group(['prefix' => 'finance', 'as' => 'finance.'], function () {
            Route::get('create/in', 'FinanceController@createin')->name('createin');
            Route::get('create/out', 'FinanceController@createout')->name('createout');
            Route::get('pemasukan/index', 'FinanceController@incomeindex')->name('incomeindex');
            Route::get('pengeluaran/index', 'FinanceController@outcomeindex')->name('outcomeindex');
            Route::post('datatable/api/income', 'FinanceController@datatableincome')->name('datatableincome');
            Route::post('datatable/api/outcome', 'FinanceController@datatableoutcome')->name('datatableoutcome');
            Route::get('document/print', 'FinanceController@showreportfinance')->name('showreportfinance');
        });

        Route::resource('donatur', 'DonaturController');
        Route::group(['prefix' => 'donatur', 'as' => 'donatur.'], function () {
            Route::get('document/print/{id}/tandaterimadaging', 'DonaturController@showtandaterima')->name('showtandaterima');
            Route::get('document/print/{id}/ucapanterimakasih', 'DonaturController@showucapanterimakasih')->name('showucapanterimakasih');
            Route::get('document/print/datadonatur', 'DonaturController@showdatadonatur')->name('showdatadonatur');
            Route::post('datatable/api', 'DonaturController@datatable')->name('datatable');
        });

        Route::resource('donaturcandidate', 'DonaturCandidateController');
        Route::group(['prefix' => 'donaturcandidate', 'as' => 'donaturcandidate.'], function () {
            Route::get('document/print/{id}/envelope', 'DonaturCandidateController@printenvelope')->name('printenvelope');
            Route::get('document/print/{id}/pengantar', 'DonaturCandidateController@printpengantar')->name('printpengantar');
            Route::post('datatable/api', 'DonaturCandidateController@datatable')->name('datatable');
        });

        Route::resource('employee', 'EmployeeController');
        Route::group(['prefix' => 'employee', 'as' => 'employee.'], function () {
            Route::post('datatable/api', 'EmployeeController@datatable')->name('datatable');
        });

        Route::group(['prefix' => 'user', 'as' => 'user.'], function () {
            Route::get('/', 'UserController@index')->name('index');
            Route::get('/create', 'UserController@create')->name('create');
            Route::post('/store', 'UserController@store')->name('store');
            Route::post('/destroy', 'UserController@destroy')->name('destroy');
            Route::get('/edit/{user_id}', 'UserController@edit')->name('edit');
            Route::put('/update/{user_id}', 'UserController@update')->name('update');
            Route::get('/all/{action}', 'UserController@userAll')->name('all');
            Route::get('/delete/{action}', 'UserController@destroy')->name('delete');
            Route::post('datatable/api', 'UserController@datatable')->name('datatable');
        });

        Route::resource('role', RoleController::class);
        Route::resource('privilege', PrivilegeController::class);
        Route::group(['prefix' => 'privilege', 'as' => 'privilege.'], function () {
            Route::post('/datatable/api', 'PrivilegeController@datatable')->name('datatable');
        });
    });
});
