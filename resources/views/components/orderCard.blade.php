@props(['order'])
<div class ="bg-card rounded-2xl flex flex-row mb-5 w-5/6 p-1 ring-3 ring-gray-400" >

    <div class="flex flex-col w-4/10">
        <h1 class="text-foreground font-bold text-3xl pt-4 mb-5"><x-lucide-user class="size-10 inline fill-current text-primary" /> {{$order['user']->name}}  </h1>
        <x-orderStatus :status="$order['order_status']"></x-orderStatus>
        <hr class="border-1 border-gray-400 w-full mt-auto">
        <h3 class="mt-auto mb-3 text-center"><a href="/dashboard/orders/{{ $order['id'] }}" class="bg-button-primary rounded-3xl text-xl py-2 px-5  text-white hover:text-accent transaction duration-300 mb-50 font-bold">  عرض التفاصيل  > </a></h3>
    </div>
    <hr class="ring-1 ring-gray-400 w-0 h-48">
    <div class="flex flex-row justify-center gap-3 w-full p-4">

        @for($i=0;$i<5&&$i<count($order['books']);$i++)
            <img class="h-40 w-30" src={{asset('storage/'.$order['books'][$i]->image_path)}}>
        @endfor
   </div>

    <hr class="ring-1 ring-gray-400 w-0 h-48">
    <div class='ms-auto w-4/10 flex flex-col justify-center gap-5 items-center'>
        <div>
        <h1 class="text-[26px] text-primary font-[700]"> <x-lucide-circle-dollar-sign class="h-8 w-8 mb-1 inline"/> {{ $order['total_price'] }} </h1>
        <h2>{{ $order['payment_status'] }}</h2>
        </div>
        <hr class="border-1 border-gray-400 w-full h-0">
        <h1 class="text-center h-15 text-[22px] font-[600]"> <x-lucide-map-pin class="w-8 h-8 inline text-primary stroke-[2]" />{{ $order['location'] }}</h1>
    </div>

</div>
