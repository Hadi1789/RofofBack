@props(['order'])
<div class ="bg-card rounded-2xl flex flex-row mb-5 w-5/6 p-1 ring-3 ring-gray-400" >

    <div class=" w-3/10">
        <h1 class="text-foreground font-bold text-2xl pt-4 pr-6">{{$order['user']->name}}</h1>
        <h1 class="pt-5 pr-3 font-bold">{{$order['order_status']}}</h1>
        <hr class="border-1 border-gray-400 w-38 mt-10">
        <h3 class="mt-8 mr-2"><a href="/dashboard/orders/{{ $order['id'] }}" class="bg-button-primary rounded-3xl text-l p-2 text-white hover:text-accent transaction duration-300 mb-50 font-bold">  عرض التفاصيل  > </a></h3>
    </div>
    <hr class="border-1 border-gray-400 w-0 h-full">
    <div class="flex flex-row justify-center gap-3 w-full p-4">

        @for($i=0;$i<5&&$i<count($order['books']);$i++)
            <img class="h-40 w-30" src={{asset('storage/'.$order['books'][$i]->image_path)}}>
        @endfor
   </div>

    <hr class="border-1 border-gray-400 w-0 h-full">
    <div class='ms-auto w-2/10 flex flex-col justify-center gap-5 items-center'>
        <div>
        <h1 class="text-[22px] text-primary font-[700]">{{ $order['total_price'] }}</h1>
        <h2>{{ $order['payment_status'] }}</h2>
        </div>
        <hr class="border-1 border-gray-400 w-30 ">
        <h1 class="text-center h-15">{{ $order['location'] }}</h1>
    </div>

</div>
