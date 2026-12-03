@php
    $faviconPath = null;

    try {
        $faviconPath = app(\App\Services\SettingsService::class)->get('favicon_path');
    } catch (\Throwable $e) {
        // settings not available yet: use the default icon
    }
@endphp

@if($faviconPath)
    {{-- ?v= changes with every new upload, so browsers never keep the old icon --}}
    <link rel="icon" href="{{ asset('storage/' . $faviconPath) }}?v={{ substr(md5($faviconPath), 0, 8) }}">
    <link rel="apple-touch-icon" href="{{ asset('storage/' . $faviconPath) }}?v={{ substr(md5($faviconPath), 0, 8) }}">
@else
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=1">
@endif
