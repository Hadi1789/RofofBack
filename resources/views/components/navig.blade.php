@props(['active'=>false])
<li class ="hover:text-accent hover:pt-0.5 hover:underline hover:underline-offset-25
transaction duration-300 text-5xl pt-2 pb-3 mb-0 font-extrabold {{$active ? "text-accent pt-0.5 underline underline-offset-20":""}}" ><a href="{{ $attributes["href"] }}">{{ $slot }}</a></li>
