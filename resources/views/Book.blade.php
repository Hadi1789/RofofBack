<x-dashboard>
    <section class="flex flex row gap-8">
        <div class="bg-card w-fit rounded-3xl h-120 w-80 ring-3 ring-gray-400">
            <img src="{{asset('storage/'.$book['image_path'])}}" alt="" class="h-110 w-90 mt-5">
        </div>

        <div class="bg-card w-85 rounded-3xl h-120 p-4 ring-3 ring-gray-400">
            <h1 class="text-3xl font-[550] text-white bg-primary py-2 text-center mb-4 rounded-2xl  ">{{$book['title']}}</h1>

            <x-bookInfoLine>
                <x-slot:name>المؤلف :</x-slot:name>
                <x-slot:data>{{ $book['author'] }}</x-slot:data>
            </x-bookInfoLine>
            <x-bookInfoLine>
                <x-slot:name>التصنيف : </x-slot:name>
                <x-slot:data> <x-categorytag class="inline" :category="$book['category']"></x-categorytag> </x-slot:data>
            </x-bookInfoLine>
            <x-bookInfoLine>
                <x-slot:name>السعر : </x-slot:name>
                <x-slot:data>{{ $book['price'] }}</x-slot:data>
            </x-bookInfoLine>
            <x-bookInfoLine>
                <x-slot:name>عدد النسخ الكلي : </x-slot:name>
                <x-slot:data>{{ $book['total_copies'] }}</x-slot:data>
            </x-bookInfoLine>
            <x-bookInfoLine>
                <x-slot:name>عدد النسخ المتوفرة : </x-slot:name>
                <x-slot:data>{{ $book['availabel_copies'] }}</x-slot:data>
            </x-bookInfoLine>

            <x-form.button class="w-full mt-2 py-3 pr-5">إضافة المزيد من النسخ +</x-form.button>
        </div>
        <div class="flex flex-col bg-card w-165 rounded-3xl h-120 ring-3 ring-gray-400 p-4 ">
            <h1 class="text-3xl font-[550] text-white bg-primary py-2 px-8 rounded-2xl mx-auto ">وصف الكتاب</h1>
            <p class="min-h-75 h-fit text-[18px] border border-0.5 border-gray-500 rounded-xl p-3 mt-4 bg-gray-300/50">{{$book['description']}}</p>
            <div class="flex flex row justify-center mt-5 gap-10">
                <x-form.button class="bg-red-900 text-3xl">حذف</x-form.button>
                <x-form.button>تعديل</x-form.button>

            </div>
        </div>
    </section>

    <!--<x-form.button >حذف الكتاب</x-form.button>

        <form name="deleteForm" action="/books" method="post" class="hidden">
            @csrf
            @method('DELETE')
        </form>
    -->

</x-dashboard>
