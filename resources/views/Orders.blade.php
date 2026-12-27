<x-dashboard>
    <div class="grid grid-cols-2 gap-15">
        @foreach($orders as $order)
            <x-orderCard :order="$order"></x-orderCard>
        @endforeach
    </div>
</x-dashboard>
