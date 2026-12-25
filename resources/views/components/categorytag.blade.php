@props(['category'])

<h1 {{ $attributes->merge(["class"=>" bg-accent text-xl text-center rounded-3xl w-fit px-5 py-1"])}}> {{ $category['name']   }}</h1>

