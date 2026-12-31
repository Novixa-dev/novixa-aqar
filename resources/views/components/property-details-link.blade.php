@props(['property'])

<a href="{{ route('property.detail', $property->id) }}"
   class="inline-flex min-h-12 w-full items-center justify-center gap-2.5 rounded-xl bg-[#756254] px-4 py-2.5 text-center text-sm font-bold text-white shadow-sm transition-colors hover:bg-[#5A4B40] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#756254]">
    <span>{{ app()->getLocale() === 'ar' ? 'عرض التفاصيل والحجز' : 'View Details & Book' }}</span>
    <svg class="size-5 shrink-0 rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12h15m-6-6 6 6-6 6" />
    </svg>
</a>
