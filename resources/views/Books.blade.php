<x-dashboard>
    <div class="grid grid-cols-3">
        @foreach ($books as $book)
            <div>
                {{$book['image_path']}}
                <img src="{{asset('storage/'.$book['image_path'])}}" alt="">
                {{ $book['title'] }}
            </div>
        @endforeach

    </div>

</x-dashboard>
