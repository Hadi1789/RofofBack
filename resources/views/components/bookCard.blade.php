@props(['book'])

<div class ="bg-card rounded-2xl flex flex-row w-170 p-1 pl-4 ring-3 ring-gray-400" >
    <img src="{{asset('storage/'.$book['image_path'])}}" alt="" class ="w-50 h-70 p-5 rounded-xl">
    <div class ="flex flex-col justify-between my-5 gap-2 w-full">
        <h1 class ="text-foreground text-5xl font-bold">{{$book['title']}}</h1>
        <h2 class ="text-placeholder text-2xl">{{ $book['author'] }}</h2>
        <x-categorytag class="my-4" :category="$book['category']"></x-categorytag>
        <hr class="border-gray-300">
        <h2 class="font-bold text-xl text-gray-800">{{$book['price']}}</h2>
        <div class="flex flex-row justify-between ">
            <x-status :available="$book['availabel_copies']"></x-status>
            <a href="/dashboard/books/{{ $book['id'] }}"class="mr-auto font-bold bg-button-primary transaction duration-400 text-white py-1 px-6 rounded-3xl hover:text-accent">مشاهدة التفاصيل  ></a>
        </div>

    </div>
</div>
