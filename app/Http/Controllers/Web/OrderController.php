<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    public function index(){
        $orders = Order::with('user')->get();

        return view('Orders',['orders'=>$orders]);
    }

    public function show($id){
        return view('Order');
    }
}
