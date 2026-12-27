<x-dashboard>
    <div class="grid grid-cols-3 gap-5">
            @foreach($books as $book)
            <x-bookCard :book="$book" ></x-bookCard>
            @endforeach
            <div class ="bg-card rounded-2xl flex flex-row w-115  pl-4 ring-3 ring-gray-400" >
            <a href="/dashboard/books/create" class="bg-button-primary text-white w-fit text-4xl p-4 hover:text-accent transaction duration-400 font-extrabold rounded-3xl m-auto">إضافة كتاب +</a>
            </div>
        </div>

</x-dashboard>
