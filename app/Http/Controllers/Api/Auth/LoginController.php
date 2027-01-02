<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;


class LoginController extends Controller
{
    public function store(Request $request){
        $user_data=$request->validate([
            'phone'=>['required','digits:10','starts_with:09'],
            'password'=>['required']
        ]);

        if(!Auth::attempt($user_data)){
            return response()->json("رقم الهاتف أو كلمة المرور خطأ",401);
        }

        $user=$request->user();
        $t=$user->createToken('login_token')->plainTextToken;

        return response()->json($t);


    }

    public function destroy(Request $request){
        $request->user()->currentAccessToken()->delete();

        return response()->noContent();
    }
}
