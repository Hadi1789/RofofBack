@props(['available'])
<h1 class="w-fit font-medium text-xl text-center mx-auto py-1 px-2 rounded-2xl text-white {{ $available? "bg-green-900":"bg-red-900" }}">{{ $available===0?"غير متوافر":"متوفر ".$available." "."نسخ " }}</h1>



