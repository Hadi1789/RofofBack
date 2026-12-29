<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function order(Request $request){
        $totalPrice= 0;




        $order=Order::create([
            'user_id' => $request->user()->id,
            'order_status' => 'قيد التحضير',
            'payment_status' =>$request->payment_method==="تحويل بنكي"? 'مدفوع':'غير مدفوع',
            'total_price' => '0',
            'payment_method'=>$request->payment_method,
            'location'=>$request->location
        ]);

        foreach($request->orderItems as $item){
            $book=Book::where('id',$item['book_id'])->firstorFail();

            OrderItem::create([
                'order_id' => $order->id,
                'book_id' => $book->id,
                'return_date' => $item['return_date'],
                'price' => $book->price
            ]);

            $totalPrice+= $book->price;
        }
        $order->update(['total_price'=>$totalPrice]);

        return response()->json($order->load('orderItems.books'), 200);
    }

    public function index(Request $request){
        if($request->user()->can('Admin')){
           $orders=Order::all();
           return response()->json($orders, 200);
        }
        $orders=$request->user()->orders();

        return response()->json($orders, 200);
    }
}
