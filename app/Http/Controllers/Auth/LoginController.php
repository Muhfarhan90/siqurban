<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function login(Request $request)
    {
        $rules = [
            'username' => 'required',
            'password' => 'required',
        ];
        $this->validate($request, $rules);

        $login = [
            'username' => $request->username,
            'password' => $request->password
        ];
        
        $user = User::where('username', $request->username)->first();

        if (isset($user) ) {
            if (Auth::attempt($login)) {
                return redirect()->route('index');
            }
            else {
                return redirect()->route('login')->withError('Username/Password salah!');
            }
        }else {
            return redirect()->route('login')->withError('Akun tidak ditemukan/belum aktif!');
        }
    }

    protected function loggedOut(Request $request)
    {
        $user = User::find($request['id']);
        $user->update([
            'lastlogin' => date('Y-m-d H:i:s'),  
        ]);
        return redirect()->route('login');
    }
}
