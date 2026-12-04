{{-- The tagline from Settings → General. Falls back to a default when it is empty. --}}
@props(['fallback' => 'A modern blogging platform. Read, write, and explore ideas.'])

<p {{ $attributes }}>{{ trim((string) config('app.tagline')) ?: $fallback }}</p>
