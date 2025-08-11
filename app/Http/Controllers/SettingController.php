<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SettingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $auth = Auth::user();
        return view('setting.index', compact('auth'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        DB::beginTransaction();
        try {

            $user = User::where('id', $request->id)
                ->first();

            $user->name = $request->nama;
            $user->username = $request->username;
            $user->password = bcrypt($request->password);
            $user->save();

            DB::commit();
            return response()->json([
                'status' => 200,
                'message' => 'Berhasil',
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'status' => 400,
                'message' => $e->getMessage(),
            ]);
        }
    }
}
