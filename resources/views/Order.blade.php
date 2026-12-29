<x-dashboard>
    <section class="flex flex-row justify-between">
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
                    @error('copies_error')
    <div class="alert alert-danger text-red-900 font-medium">
        {{ $message }}
    </div>
@enderror
                </form>

                @if($order['payment_status']==="غير مدفوع")
                    <x-form.button class="bg-red-900 text-[20px]" form="changePaymentStatus">تغير الحالة إلى مدفوع</x-form.button>
                @endif
            </div>

        </div>
        <div class="bg-card pt-3 rounded-3xl ring-3 ring-gray-400 ml-3">
            <h1 class="text-4xl bg-primary py-2 px-3 rounded-2xl w-fit mr-65 mb-3 font-extrabold text-white mr-20">الكتب المطلوبة مع تواريخ الإرجاع</h1>
            <div class="grid grid-cols-2 gap-5  p-3 ">
                @foreach($order['books'] as $book)
                    <x-bookCard class="h-fit" :book="$book" ></x-bookCard>
                @endforeach
            </div>

        </div>
    </section>

    <form action="/dashboard/orders/{{ $order['id'] }}/paymentStatus" method="POST" class="hidden" id="changePaymentStatus"
        onsubmit="if(!confirm('هل أنت متأكد من تغيير حالة الطلب؟')) return false; this.querySelector('button').disabled = true;">
        @csrf
        @method('PATCH')
    </form>



</x-dashboard>
