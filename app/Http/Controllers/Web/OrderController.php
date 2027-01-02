<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Book;

class OrderController extends Controller
{
    public function index(){
        $orders = Order::with('user')->get();

        return view('Orders',['orders'=>$orders]);
    }

    public function show($id){
        $order=Order::find($id);

        return view('Order',['order'=>$order]);

        }

    public function update_payment_status($id){
        $order=Order::find($id);
        $order->update(['payment_status'=>"مدفوع"]);
        return redirect('/dashboard/orders/'.$id);
    }

    public function update_order_status($id){
        $order=Order::find($id);

        if($order['order_status']==="تم الإرسال"){
            if($order['payment_status']==="مدفوع"){
                $order->update(['order_status'=>"تم الاستلام"]);
            }
            else
                throw ValidationException::withMessages([
                    'payment_error' => 'يجب أن يتم يكون الطلب مدفوعا قبل استلامه',
                ]);
        }

        if($order['order_status']==="قيد التحضير"){
            foreach($order->books as $book){
                if($book['availabel_copies']===0){
                    throw ValidationException::withMessages([
                'copies_error' => 'أحد الكتب الخاصة بالطلبية غير متوفرة الان',
            ]);
                }
            }
            $order->update(['order_status'=>"تم الإرسال"]);
            foreach($order->books as $book){
                $book->update(['availabel_copies'=>$book['availabel_copies']-1,]);
            }
        }

        return redirect('/dashboard/orders/'.$id);
    }

    public function reportOrderTime(Request $request){
        
        $orders=Order::with('user')->whereBetween('created_at',[
            $request->start_date. ' 00:00:00',
            $request->end_date. ' 23:59:59'
        ])->get();
        
        return view('OrdersReport',['orders'=>$orders]);
    }

}