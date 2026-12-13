@php
    $classes="autofill:shadow-[inset_0_0_0px_1000px_white]
    bg-white-900
    text-input-foreground
     text-xl m-2

     placeholder:text-right
    border-2 border-gray-600 rounded-xl
    w-100 h-12
    pr-4
    p-2
    ";
@endphp
<!--<div class ="relative">
    <span class="absolute">
        <img src="{{ Vite::asset('resources/images/phone.jpg') }}" alt="" class="w-7 [image-rendering:pixelated]">
    </span>-->
<div class ="flex flex-col gap-2 mb-5">
    <label class ="text-right ml-auto text-xl block" for={{ $attributes['name']}}>{{ $slot }}</label>
<input {{$attributes->merge(["class"=>$classes])}}>
</div>


