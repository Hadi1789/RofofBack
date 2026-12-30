<x-dashboard>

    <section class="flex flex-row justify-center gap-15 mt-5">
        <div class="bg-card w-fit rounded-3xl h-120 w-80 ring-3 ring-gray-400">
            <img src="{{asset('storage/'.$book['image_path'])}}" alt="" class="h-110 w-90 mt-5">
        </div>

        <div class="bg-card w-100 rounded-3xl h-120 p-4 ring-3 ring-gray-400">
            <h1 class="text-3xl font-[550] text-white bg-primary py-2 text-center mb-4 rounded-2xl  ">{{$book['title']}}</h1>



            <x-bookInfoLine>
                <x-slot:name>عدد النسخ الكلي : </x-slot:name>
                <x-slot:data>{{ $book['total_copies'] }}</x-slot:data>
            </x-bookInfoLine>
            <x-bookInfoLine>
                <x-slot:name>عدد النسخ المتوفرة : </x-slot:name>
                <x-slot:data>{{ $book['availabel_copies'] }}</x-slot:data>
            </x-bookInfoLine>
            <form class="ring-3 ring-gray-400 rounded-2xl py-3 pl-4 mt-10" action="/dashboard/books/{{$book['id']}}/updateCopies" method="POST">
                @csrf
                @method('PATCH')
                <h1 class="text-2xl text-primary font-[700] text-center ">كم نسخة تريد إضافتها ؟</h1>
                <x-form.input name="new_copies" class="w-full " placeholder="ادخل الكمية التي تريد إضافتها"></x-form.input>
                <x-form.button class="w-full mr-2">إضافة النسخ</x-form.button>
            </form>
        </div>

    </section>

    <!--<x-form.button >حذف الكتاب</x-form.button>

        <form name="deleteForm" action="/books" method="post" class="hidden">
            @csrf
            @method('DELETE')
        </form>
    -->



</x-dashboard>
