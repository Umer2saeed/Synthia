{{--
| Shows the uploaded logo from Settings. If there is none, it shows the default
| icon + site name.
|
| <x-site-logo />                          normal
| <x-site-logo height="h-10" />            bigger logo image
| <x-site-logo :light="true" />            white text, for dark or gradient backgrounds
--}}
@props(['height' => 'h-8', 'light' => false])

@php
    $siteSettings = app(\App\Services\SettingsService::class);
    $siteName     = $siteSettings->get('site_name') ?: config('app.name');
    $logoPath     = $siteSettings->get('logo_path');
@endphp

@if($logoPath)
    <img src="{{ asset('storage/' . $logoPath) }}?v={{ substr(md5($logoPath), 0, 8) }}"
         alt="{{ $siteName }}"
        {{ $attributes->merge(['class' => $height . ' w-auto object-contain']) }}>
@else
    <span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5']) }}>
        <span class="w-8 h-8 rounded-lg bg-indigo-600 flex items-center justify-center shrink-0">
            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
            </svg>
        </span>
        <span class="text-lg font-bold tracking-tight {{ $light ? 'text-white' : 'text-gray-900 dark:text-white' }}">
            {{ $siteName }}
        </span>
    </span>
@endif
