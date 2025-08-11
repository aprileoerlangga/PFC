<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function viewLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        try {
            $request->validate(
                [
                    'username' => 'required',
                    'password' => 'required',
                ],
                [
                    'username.required' => 'Harap input Username',
                    'password.required' => 'Harap input Password'
                ]
            );

            $user_login = User::where('username', $request->username)->first();
            if ($user_login == null) {
                Session::flash('error', 'Periksa Kembali username dan Password');
                return redirect(route('loginView'));
            }

            $data = [
                'username' => $request->username,
                'password' => $request->password
            ];

            if (Auth::attempt($data)) {
                Auth::user();
                Session::flash('success', 'Berhasil Login');
                return redirect(route('dashboard.index'));
            }

            Session::flash('error', 'Periksa kembali username dan password');
            return redirect(route('loginView'));
        } catch (\Throwable $th) {
            Session::flash('error', $th->getMessage() . ' - ' . $th->getLine());
            return redirect(route('loginView'));
        }
    }

    public function logout()
    {
        Auth::logout();
        return redirect(route('loginView'));
    }
}
