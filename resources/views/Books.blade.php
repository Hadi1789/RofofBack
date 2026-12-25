<x-dashboard>
    <div class="grid grid-cols-3 gap-180">
            @foreach($books as $book)
            <x-bookCard :book="$book" ></x-bookCard>
            @endforeach

    </div>

</x-dashboard>
