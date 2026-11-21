<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen overflow-x-hidden bg-zinc-50 text-zinc-900 antialiased dark:bg-[#06070B] dark:text-zinc-100">
        <div class="pointer-events-none fixed inset-0 hidden bg-[radial-gradient(circle_at_top,rgba(6,182,212,0.12),transparent_50%)] dark:block"></div>

        <div class="relative z-10 min-h-screen">
            {{ $slot }}
        </div>

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
