<x-dashboard>
    <div class="grid grid-cols-2 gap-20">
            @foreach($books as $book)
            <x-bookCard :book="$book" ></x-bookCard>
            @endforeach
            <a href="/dashboard/books/create" class="bg-button-primary text-white w-fit text-4xl p-4 font-extrabold rounded-3xl m-auto">إضافة كتاب +</a>
    </div>

</x-dashboard>
