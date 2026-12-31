@props(['property', 'local' => false, 'showLabel' => false])

@if($property->hasVirtualExperience())
    @php($label = app()->getLocale() === 'ar' ? 'جولة افتراضية / 3D' : 'Virtual Tour / 3D')
    <a href="{{ ($local ? '' : route('property.detail', $property->id)).'#virtual-tour-section' }}"
       aria-label="{{ $label }}: {{ $property->title }}"
       title="{{ $label }}"
       {{ $attributes->class('inline-flex min-h-11 min-w-11 items-center justify-center gap-2 rounded-xl bg-violet-700 px-3 text-xs font-bold text-white shadow-lg shadow-black/20 transition-colors hover:bg-violet-600 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-violet-500') }}>
        <svg class="size-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5l4.72-4.72a.75.75 0 011.28.53v11.38a.75.75 0 01-1.28.53l-4.72-4.72M4.5 18.75h9a2.25 2.25 0 002.25-2.25v-9a2.25 2.25 0 00-2.25-2.25h-9A2.25 2.25 0 002.25 7.5v9a2.25 2.25 0 002.25 2.25z" />
        </svg>
        @if($showLabel)
            <span class="hidden sm:inline">{{ $label }}</span>
        @endif
    </a>
@endif
