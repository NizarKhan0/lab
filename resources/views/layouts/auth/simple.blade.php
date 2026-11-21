<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head', ['robots' => 'noindex, nofollow'])
    </head>
    <body class="h-dvh overflow-hidden bg-[#06070B] text-zinc-100 antialiased">
        <div class="relative flex h-dvh flex-col items-center justify-center gap-6 overflow-hidden p-6 md:p-10">
            <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_top,rgba(6,182,212,0.14),transparent_55%)]"></div>
            <div class="relative z-10 flex w-full max-w-sm flex-col gap-3">
                <a href="{{ route('home') }}" class="flex flex-col items-center gap-2 font-medium" wire:navigate>
                    <span class="flex h-10 w-10 items-center justify-center rounded-lg border border-cyan-500/30 bg-[#0A0D16] shadow-[0_0_20px_rgba(6,182,212,0.18)]">
                        <x-app-logo-icon class="size-6 fill-current text-cyan-400" />
                    </span>
                    <span class="font-mono text-xs uppercase tracking-[0.22em] text-cyan-400">MyLabCore // Console</span>
                </a>
                <div class="flex flex-col gap-6 rounded-xl border border-cyan-500/20 bg-[#0A0D16]/90 p-6 shadow-2xl backdrop-blur-md">
                    {{ $slot }}
                </div>
            </div>
        </div>

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
