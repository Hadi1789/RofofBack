<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(){
        $users=User::Where('is_librarian',false)->get();
        return view('Users',['users'=>$users]);
    }

    public function chargeWallet(Request $request,$id){
        $data = $request->validate([
            'amount' => ['required','numeric','min:1']
        ]);

        $user=User::findOrFail($id);

        $user->update([
            'wallet' => $user->wallet + $data['amount']
        ]);

        return redirect('/dashboard/users');
    }
}