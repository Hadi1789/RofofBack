<x-dashboard>
    <div class="flex flex-col items-center justify-center mt-4">
        @foreach($orders as $order)
            <x-orderCard :order="$order"></x-orderCard>
        @endforeach
    </div>
</x-dashboard>
