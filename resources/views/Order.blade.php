@php
    $books=$order['books'];
    $orders=$order['orderItems'];
@endphp

<x-dashboard>
    <section class="flex flex-row justify-between mt-5">
        <div class="bg-card w-122 rounded-3xl h-fit  p-4 ring-3 ring-gray-400">
            <h1 class="text-3xl font-[550] text-white bg-primary py-2 text-center mb-4 rounded-2xl  ">معلومات الطلب</h1>

            <x-bookInfoLine>
                <x-slot:name>صاحب الطلب : </x-slot:name>
                <x-slot:data>{{ $order['user']->name }}</x-slot:data>
            </x-bookInfoLine>
            <x-bookInfoLine>
                <x-slot:name>حالة الطلب : </x-slot:name>
                <x-slot:data>{{ $order['order_status'] }}</x-slot:data>
            </x-bookInfoLine>
            <x-bookInfoLine>
                <x-slot:name>طريقة الدفع : </x-slot:name>
                <x-slot:data>{{ $order['payment_method'] }}</x-slot:data>
            </x-bookInfoLine>
            <x-bookInfoLine>
                <x-slot:name>حالة الدفع : </x-slot:name>
                <x-slot:data>{{ $order['payment_status'] }}</x-slot:data>
            </x-bookInfoLine>
            <x-bookInfoLine>
                <x-slot:name>السعر الكلي : </x-slot:name>
                <x-slot:data>{{ $order['total_price'] }}</x-slot:data>
            </x-bookInfoLine>
            <x-bookInfoLine>
                <x-slot:name>موقع الطلب</x-slot:name>
                <x-slot:data>{{ $order['location'] }}</x-slot:data>
            </x-bookInfoLine>
            <div class="flex flex-row justify-center gap-5">
                <form action="/dashboard/orders/{{ $order['id'] }}/orderStatus" method="POST" class="" id="changeOrderStatus"
                    onsubmit="if(!confirm('هل أنت متأكد من تغيير حالة الطلب؟')) return false; this.querySelector('button').disabled = true;">

                    @csrf
                    @method('PATCH')
                    @if($order['order_status']!=="تم الاستلام")
                        <x-form.button form="changeOrderStatus" >{{ $order['order_status']==="قيد التحضير"?"إرسال الطلب":"تسليم الطلب" }}</x-form.button>
                    @endif
                    @if ($errors->any())
    <div class="text-red-900 font-medium text-xl">
        <ul class="list-disc list-inside mt-2 text-sm">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
                </form>

                @if($order['payment_status']==="غير مدفوع")
                    <x-form.button class="bg-red-900 text-[20px]" form="changePaymentStatus">تغير الحالة إلى مدفوع</x-form.button>
                @endif
            </div>

        </div>
        <div class="bg-card pt-3 rounded-3xl ring-3 ring-gray-400 ml-3">
            <h1 class="text-4xl bg-primary py-2 px-3 rounded-2xl w-fit mr-65 mb-3 font-extrabold text-white mr-20">الكتب المطلوبة مع تواريخ الإرجاع</h1>
            <div class="grid grid-cols-2 gap-5  p-3 ">
                @for($i=0;$i<count($books);$i++)
                <div class="flex flex-col">
                    <x-bookCard class="" :book="$books[$i]" ></x-bookCard>
                    <div class="bg-gray-400 rounded-2xl py-2 px-5 mt-3 font-bold text-2xl flex flex-row justify-between ">
                        <h1>تاريخ الإرجاع : </h1>
                        <h1>{{ $orders[$i]['return_date'] }}</h1>
                    </div>
                </div>

                @endfor
            </div>

        </div>
    </section>

    <form action="/dashboard/orders/{{ $order['id'] }}/paymentStatus" method="POST" class="hidden" id="changePaymentStatus"
        onsubmit="if(!confirm('هل أنت متأكد من تغيير حالة الطلب؟')) return false; this.querySelector('button').disabled = true;">
        @csrf
        @method('PATCH')
    </form>



</x-dashboard>
