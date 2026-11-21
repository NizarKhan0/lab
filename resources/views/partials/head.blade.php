<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
@if (! empty($robots ?? null))
    <meta name="robots" content="{{ $robots }}" />
@endif

@php
    $labSettings = \App\Models\LabSetting::current();
    $siteTitle = $labSettings->site_title ?: config('app.name', 'MyLabCore');
    $faviconUrl = $labSettings->faviconUrl();
@endphp

<title>
    {{ filled($title ?? null) && $title !== $siteTitle ? $title.' - '.$siteTitle : $siteTitle }}
</title>

<link rel="icon" href="{{ $faviconUrl }}">

@fonts

@vite(['resources/css/app.css', 'resources/js/app.js'])
@fluxAppearance
