@props(['embed', 'url'])

@php($isAr = app()->getLocale() === 'ar')

<kuula-tour wire:ignore class="group flex flex-col bg-[#211C19] text-white fullscreen:h-dvh">
    <div class="h-[clamp(20rem,60svh,38rem)] min-h-0 flex-none group-fullscreen:flex-1 [&>iframe]:block [&>iframe]:size-full">
        {!! $embed !!}
    </div>
    <div class="flex flex-wrap items-center justify-between gap-2 p-3 sm:px-5">
        <p class="text-sm text-stone-200">{{ $isAr ? 'اسحب الصورة للنظر حولك، واضغط على سهم داخلها للانتقال.' : 'Drag the panorama to look around, and click an arrow in the scene to move.' }}</p>
        <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" data-kuula-fullscreen
           class="inline-flex min-h-11 items-center gap-2 rounded-lg bg-white/10 px-3 text-sm font-bold hover:bg-white/20"
           data-exit-label="{{ $isAr ? 'الخروج من ملء الشاشة' : 'Exit fullscreen' }}">
            <svg class="size-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 4H4v4m12-4h4v4M4 16v4h4m12-4v4h-4"/>
            </svg>
            <span>{{ $isAr ? 'ملء الشاشة' : 'Fullscreen' }}</span>
        </a>
    </div>
</kuula-tour>
