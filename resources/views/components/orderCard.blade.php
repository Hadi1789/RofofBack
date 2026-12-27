@props(['order'])
<div class ="bg-card rounded-2xl flex flex-row  w-180 p-1 px-4 ring-3 ring-gray-400" >

    <div class=" w-70">
        <h1 class="text-foreground font-bold text-2xl pt-4 pr-6">{{$order['user']->name}}</h1>
        <h1 class="pt-5 pr-3 font-bold">{{$order['order_status']}}</h1>
        <hr class="border-1 border-gray-400 w-38 mt-10">
        <h3 class="mt-8 mr-2"><a href="/dashboard/orders/{{ $order['id'] }}" class="bg-button-primary rounded-3xl text-l p-2 text-white hover:text-accent transaction duration-300 mb-50 font-bold">  عرض التفاصيل  > </a></h3>
    </div>
    <hr class="border-1 border-gray-400 w-0 h-full">
    <div class="flex flex-row justify-center gap-3 w-full h-55 p-4">

        @for($i=0;$i<3&&$i<count($order['books']);$i++)
            <img class="h-40 w-30" src={{asset('storage/'.$order['books'][$i]->image_path)}}>
        @endfor
   </div>

    <hr class="border-1 border-gray-400 w-0 h-full">
    <div class='ms-auto w-45 flex flex-col justify-center items-center'>
        <h1>{{ $order['total_price'] }}</h1>
        <h2>{{ $order['payment_status'] }}</h2>
        <hr class="border-1 border-gray-400 w-25 mt-10">
        <h1>{{ $order['location'] }}</h1>
    </div>

</div>
