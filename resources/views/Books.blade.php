<x-dashboard>
    <div>
        <form action="/dashboard/books" method="GET" class="flex flex-row items-center">
            <x-form.input id="title" name="title" class="bg-card" placeholder="أبحث عن عنوان الكتاب هنا"></x-form.input>
            <x-form.button class="h-fit w-fit px-3 mb-2"> بحث <x-lucide-search class="h-10 w-10 inline "/></x-form.button>
            <div class="bg-card w-fit min-w-100 max-w-220 h-15 mr-10 flex flex-row items-center gap-3 px-4 ring-3 ring-gray-400 rounded-3xl overflow-x-auto">
                @foreach($categories as $category)
                    <x-categorytag :category="$category" :radio="true" name="category"></x-categorytag>
                @endforeach

            </div>
        </form>
    </div>
    <div class="grid grid-cols-3 gap-5">
            @foreach($books as $book)
            <x-bookCard :book="$book" ></x-bookCard>
            @endforeach
            <div class ="bg-card rounded-2xl flex flex-row w-115  pl-4 h-65  ring-3 ring-gray-400" >
            <a href="/dashboard/books/create" class="bg-button-primary text-white w-fit text-4xl p-4 hover:text-accent transaction duration-400 font-extrabold rounded-3xl m-auto">إضافة كتاب +</a>
            </div>
        </div>

</x-dashboard>
