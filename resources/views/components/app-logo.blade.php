@props([
    'sidebar' => false,
])

@php
    $settings = \App\Models\LabSetting::current();
    $brandName = $settings->site_title ?: config('app.name', 'MyLabCore');
    $logoUrl = $settings->logoUrl();
@endphp

@if($sidebar)
    <flux:sidebar.brand :name="$brandName" {{ $attributes }}>
        <x-slot name="logo" class="flex aspect-square size-8 items-center justify-center overflow-hidden rounded-lg border border-cyan-500/30 bg-cyan-500/10 text-cyan-600 dark:text-cyan-400">
            @if ($logoUrl)
                <img src="{{ $logoUrl }}" alt="{{ $brandName }}" class="size-full object-cover" />
            @else
                <x-app-logo-icon class="size-5" />
            @endif
        </x-slot>
    </flux:sidebar.brand>
@else
    <flux:brand :name="$brandName" {{ $attributes }}>
        <x-slot name="logo" class="flex aspect-square size-8 items-center justify-center overflow-hidden rounded-lg border border-cyan-500/30 bg-cyan-500/10 text-cyan-600 dark:text-cyan-400">
            @if ($logoUrl)
                <img src="{{ $logoUrl }}" alt="{{ $brandName }}" class="size-full object-cover" />
            @else
                <x-app-logo-icon class="size-5" />
            @endif
        </x-slot>
    </flux:brand>
@endif
