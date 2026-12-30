@props(['category','radio'=>false])
@if (!$radio)
 <h1
{{ $attributes->merge(["class"=>" bg-accent text-[22px] text-center rounded-3xl w-fit px-5 h-fit py-1 font-medium"])}}>
 {{ $category['name']   }}
</h1>
@else
<div {{ $attributes->merge(["class"=>" bg-accent text-[22px] text-center rounded-3xl w-fit px-5 h-fit py-1 font-medium hover:text-white transaction duration-400" ])}}>
<input type='radio' id="{{$category->id}}" value="{{ $category->id }}"
{{ $attributes->merge(["class"=>"peer sr-only "]) }}>

</input>
<label for="{{$category->id}}"
    class="peer-checked:text-white">
     {{ $category['name']   }}

</label>
</div>
@endif
