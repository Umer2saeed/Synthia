{{--
| Sortable table header. Click once for the column's first direction, click again to reverse.
|
| <x-sort-th column="title" label="Title" route="admin.posts.index" default-sort="created_at" />
|
| first       : direction used on the first click (asc = A-Z / low-high, desc = high-low)
| default-sort: the column the page is sorted by when the URL has no ?sort=
--}}
@props(['column', 'label', 'route', 'first' => 'asc', 'defaultSort' => null, 'defaultDir' => 'desc'])

@php
    $sort     = request('sort', $defaultSort);
    $dir      = request('dir', $defaultDir) === 'asc' ? 'asc' : 'desc';
    $isActive = $sort === $column;
    $next     = $isActive ? ($dir === 'asc' ? 'desc' : 'asc') : $first;
    $url      = route($route, array_merge(request()->except(['page', 'sort', 'dir']), ['sort' => $column, 'dir' => $next]));
@endphp

<th class="px-5 py-4" aria-sort="{{ $isActive ? ($dir === 'asc' ? 'ascending' : 'descending') : 'none' }}">
    <a href="{{ $url }}"
       class="group inline-flex items-center gap-1.5 uppercase tracking-wider transition-colors
              {{ $isActive ? 'text-indigo-600 dark:text-indigo-400' : 'hover:text-gray-800 dark:hover:text-gray-200' }}">
        {{ $label }}

        @if($isActive && $dir === 'asc')
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/></svg>
        @elseif($isActive)
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
        @else
            <svg class="w-3.5 h-3.5 opacity-30 group-hover:opacity-80 transition-opacity" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 9l4-4 4 4M16 15l-4 4-4-4"/></svg>
        @endif
    </a>
</th>
