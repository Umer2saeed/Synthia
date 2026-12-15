{{--
| <x-category-cover :category="$category" class="absolute inset-0" />
| Shows the category image, or a coloured gradient with its first letter when it has none.
| Give it a sized parent (or size classes); it fills whatever box it is placed in.
| initial-class controls the size of the letter, e.g. initial-class="text-sm" for small thumbnails.
--}}
@props(['category', 'initialClass' => 'text-5xl'])

@php
    $palettes = [
        'from-indigo-500 to-violet-600',
        'from-sky-500 to-indigo-600',
        'from-emerald-500 to-teal-600',
        'from-rose-500 to-orange-500',
        'from-amber-500 to-orange-600',
        'from-fuchsia-500 to-purple-600',
        'from-cyan-500 to-blue-600',
        'from-lime-500 to-emerald-600',
    ];

    $palette = $palettes[abs(crc32($category->slug)) % count($palettes)];
    $initial = mb_strtoupper(mb_substr($category->name, 0, 1));
@endphp

@if($category->image_url)
    <img src="{{ $category->image_url }}"
         alt="{{ $category->name }}"
         loading="lazy"
        {{ $attributes->merge(['class' => 'w-full h-full object-cover']) }}>
@else
    <div aria-hidden="true"
        {{ $attributes->merge(['class' => 'w-full h-full flex items-center justify-center bg-gradient-to-br ' . $palette]) }}>
        <span class="font-display font-bold text-white/90 select-none {{ $initialClass }}">{{ $initial }}</span>
    </div>
@endif
