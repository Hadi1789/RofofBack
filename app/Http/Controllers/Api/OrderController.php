<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use  Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function order(Request $request){

        $request->validate([
            'payment_method' => ['required', 'string', 'in:محفظة,تحويل بنكي,عند الاستلام'],
            'location' => ['required', 'string'],
            'orderItems' => ['required', 'array', 'min:1'],
            'orderItems.*.book_id' => ['required', 'integer', 'exists:books,id'],
            'orderItems.*.return_date' => ['required', 'date', 'after_or_equal:today'],
        ]);
        
        $totalPrice= 0;
        $orderItemsARR = [];

        foreach($request->orderItems as $item){
            $book=Book::findOrFail($item['book_id']);

            $totalPrice+= $book->price;

            $orderItemsARR []= [
                'book_id' => $book->id,
                'return_date' => $item['return_date'],
                'price' => $book->price
            ];
        }

        if($request->payment_method==='محفظة'){
            if($request->user()->wallet < $totalPrice){
                throw ValidationException::withMessages([
                    'wallet' => 'رصيد المحفظة غير كافٍ لإتمام الطلب، رصيدك الحالي هو: ' . $request->user()->wallet
                ]);
            }

            $request->user()->update(['wallet'=>$request->user()->wallet-$totalPrice]);
            $paymentStatus ='مدفوع';
        }elseif($request->payment_method==='تحويل بنكي'){
            $paymentStatus ='مدفوع';
        }
        else
            $paymentStatus ='غير مدفوع';

        $order=Order::create([
            'user_id' => $request->user()->id,
            'order_status' => 'قيد التحضير',
            'payment_status' =>$paymentStatus,
            'total_price' => $totalPrice,
            'payment_method'=>$request->payment_method,
            'location'=>$request->location
        ]);

        $order->orderItems()->createMany($orderItemsARR);

        return response()->json($order->load('orderItems.books'), 200);
    }

    public function index(Request $request){
        $orders=$request->user()->orders;

        return response()->json($orders, 200);
    }
}
