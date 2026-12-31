@props(['file', 'property'])

@php($isAr = app()->getLocale() === 'ar')

<property-tour class="block bg-[#211C19] text-white" data-src="{{ $file }}" wire:ignore>
    <div data-tour-viewport class="relative h-[clamp(20rem,60svh,38rem)] bg-[#211C19]">
        <img data-tour-poster src="{{ $property->image_url }}" alt="" loading="lazy"
             class="absolute inset-0 size-full object-cover opacity-50">
        <canvas tabindex="0" aria-label="{{ $isAr ? 'المشهد التفاعلي. استخدم الأسهم لتغيير الاتجاه' : 'Interactive scene. Use arrow keys to look around' }}"
                class="relative block size-full cursor-grab touch-none active:cursor-grabbing focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-white" hidden></canvas>
        <p data-tour-status role="status" class="pointer-events-none absolute inset-x-4 bottom-4 w-fit rounded-lg bg-black/80 px-3 py-2 text-sm">
            <span data-tour-loading>{{ $isAr ? 'جارٍ تحميل الجولة…' : 'Loading tour…' }}</span>
            <span data-tour-error hidden>{{ $isAr ? 'تعذّر فتح الجولة على هذا الجهاز.' : 'The tour could not open on this device.' }}</span>
        </p>
    </div>
    <div data-tour-controls class="flex flex-wrap items-center gap-2 p-3 sm:px-5" hidden>
        <div data-tour-spots role="group" aria-label="{{ $isAr ? 'نقاط الجولة' : 'Tour viewpoints' }}" class="flex flex-wrap items-center gap-2"></div>
        <div class="ms-auto flex items-center gap-2">
            <button type="button" data-tour-action="in" class="size-10 rounded-lg bg-white/10 text-lg hover:bg-white/20" aria-label="{{ $isAr ? 'تكبير' : 'Zoom in' }}">+</button>
            <button type="button" data-tour-action="out" class="size-10 rounded-lg bg-white/10 text-lg hover:bg-white/20" aria-label="{{ $isAr ? 'تصغير' : 'Zoom out' }}">−</button>
            <button type="button" data-tour-action="reset" class="min-h-10 rounded-lg bg-white/10 px-3 text-xs font-bold hover:bg-white/20">{{ $isAr ? 'إعادة العرض' : 'Reset view' }}</button>
        </div>
        <p class="w-full text-xs text-stone-300">{{ $isAr ? 'اسحب في أي اتجاه لاستكشاف المشهد، أو اختر نقطة عرض أخرى.' : 'Drag in any direction to explore the scene, or select another viewpoint.' }}</p>
    </div>
</property-tour>
