<x-dashboard>
    <section class="flex flex-row justify-between">
        <div class="bg-card w-125 rounded-3xl h-100 2 p-4 ring-3 ring-gray-400">
            <x-bookInfoLine>
                <x-slot:name>صاحب الطلب</x-slot:name>
                <x-slot:data>{{ $order['user']->name }}</x-slot:data>
            </x-bookInfoLine>
            <x-bookInfoLine>
                <x-slot:name>حالة الطلب</x-slot:name>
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
        </div>
        <div>
            <h1 class="text-4xl mb-10 font-extrabold text-primary mr-20">الكتب المطلوبة مع تواريخ الإرجاع</h1>
            <div class="grid grid-cols-2 gap-5 ml-5">
                @foreach($order['books'] as $book)
                    <x-bookCard class="h-fit" :book="$book" ></x-bookCard>
                @endforeach
            </div>
        </div>
    </section>

</x-dashboard>
