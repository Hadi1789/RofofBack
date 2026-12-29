
    <form {{ $attributes->merge(["class"=>"bg-card flex flex-col justify-center items-center p-10 w-140 rounded-3xl"]) }} >
        {{$slot}}
    </form>
