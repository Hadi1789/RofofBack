<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\SingupRequest;
use App\Models\User;


class RegisterController extends Controller
{
    public function store(SingupRequest $request){
        $user_data=$request->validated();
        $user_data['is_librarian']=true;
        $user= User::create($user_data);
        $t=$user->createToken('singup_tokens');

        return response()->json([$t->plainTextToken], 200);
    }

    public function destroy(Request $request){
    $user=$request->user();
    $user->tokens()->delete();
    $user->delete();
    return response()->noContent();

    }
}
