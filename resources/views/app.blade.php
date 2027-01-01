@php $appearance = in_array(request()->cookie('appearance'), ['light', 'dark'], true) ? request()->cookie('appearance') : 'system'; @endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" @class(['dark' => $appearance === 'dark'])>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f8f9fa" media="(prefers-color-scheme: light)">
    <meta name="theme-color" content="#1a1e22" media="(prefers-color-scheme: dark)">
    @if ($appearance === 'system')
        {{-- Before the first paint, so that a dark screen does not flash white. --}}
        <script>
            document.documentElement.classList.toggle('dark', matchMedia('(prefers-color-scheme: dark)').matches);
        </script>
    @endif
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    @vite(['resources/js/app.ts'])
    <x-inertia::head>
        <title>{{ config('app.name') }}</title>
    </x-inertia::head>
</head>
<body>
    <x-inertia::app />
</body>
</html>
