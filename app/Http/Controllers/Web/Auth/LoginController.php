<?php

namespace App\Http\Controllers\Web\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class LoginController extends Controller
{
    public function index(){


        return view('auth.login');
    }

    public function store(Request $request){
        $user_data=$request->validate([
            'phone'=>['required','digits:10','starts_with:09'],
            'password'=>['required']
        ]);

        if(!Auth::attempt($user_data)){
            throw ValidationException::withMessages([
                'phone'=>'رقم الهاتف أو كلمة السر خاطئة'
            ]);
        }

        $user=User::where('phone','=',$user_data['phone'],)->first();

        if(!$user['is_librarian']){
            Auth::logout();
            throw ValidationException::withMessages([
                'phone'=>'this website is for librarian'
            ]);
        }


        Auth::login($user);

        $request->session()->regenerate();

        return redirect('/dashboard/books');

    }

    public function destroy(){
        Auth::logout();
        return redirect('/login');
    }
}
