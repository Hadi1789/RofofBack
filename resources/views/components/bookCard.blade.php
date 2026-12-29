@props(['book'])

<div class ="bg-card rounded-2xl flex flex-row w-115 h-fit pl-4 ring-3 ring-gray-400" >
    <img src="{{asset('storage/'.$book['image_path'])}}" alt="" class ="w-50 h-65 p-2 rounded-xl">
    <div class ="flex flex-col my-5 w-full">
        <h1 class ="text-foreground text-[34px] font-bold">{{$book['title']}}</h1>
        <h2 class ="text-placeholder text-[20px] font-bold">{{ $book['author'] }}</h2>
        <x-categorytag class="mt-3" :category="$book['category']"></x-categorytag>
        <hr class="border-gray-300 my-2 mt-auto">

        <div class="flex flex-row justify-between mb-3">
            <x-status :available="$book['availabel_copies']"></x-status>
            <hr class="border-1 border-gray-400 w-0 h-8">
           <h2 class="font-bold text-xl text-gray-800 mx-auto">{{$book['price']}}</h2>
        </div>
         <a href="/dashboard/books/{{ $book['id'] }}"class="mr-auto font-bold bg-button-primary transaction duration-400 text-white py-1 px-6 rounded-3xl hover:text-accent">مشاهدة التفاصيل  ></a>
    </div>
</div>
