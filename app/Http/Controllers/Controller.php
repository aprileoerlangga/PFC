<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    public function getToken(Request $request)
    {

        $user = null;

        $data = [
            'username' => $request->username,
            'password' => $request->password
        ];

        if (Auth::attempt($data)) {
            $user = Auth::user();
            return response()->json([
                'status' => 200,
                'message' => 'Berhasil',
                'data' => $user,
            ]);
        }

        return response()->json(['status' => 401, 'message' => 'User tidak ditemukan']);
    }

    public static function convertData($data)
    {
        if (!is_null($data)) {
            return str_replace('"', "&quot;", $data);
        }
        return "";
    }
}
