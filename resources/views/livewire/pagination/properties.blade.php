@if($paginator->hasPages())
    @php
        $isAr = app()->getLocale() === 'ar';
        $pageName = $paginator->getPageName();
        $cell = 'inline-flex size-11 shrink-0 items-center justify-center';
        $button = 'transition-colors hover:bg-[#F2ECE4] focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-[#756254] disabled:cursor-default disabled:text-slate-300 disabled:hover:bg-transparent dark:hover:bg-[#332A26] dark:disabled:text-stone-600 dark:disabled:hover:bg-transparent';
        $scrollToResults = "document.getElementById('property-results')?.scrollIntoView()";
    @endphp

    <nav aria-label="{{ $isAr ? 'صفحات العقارات' : 'Property pages' }}" class="mb-1 text-center">
        <div class="inline-flex max-w-full items-center overflow-x-auto rounded-xl border border-slate-300 bg-white text-sm font-semibold text-slate-700 shadow-sm dark:border-stone-600 dark:bg-[#1E1916] dark:text-stone-200">
            <button type="button" aria-label="{{ $isAr ? 'الصفحة السابقة' : 'Previous page' }}"
                    @disabled($paginator->onFirstPage())
                    wire:click="previousPage('{{ $pageName }}')" wire:loading.attr="disabled"
                    wire:target="previousPage,nextPage,gotoPage" x-on:click="{{ $scrollToResults }}"
                    class="{{ $cell }} {{ $button }} border-e border-slate-300 dark:border-stone-600">
                <svg class="size-4 rtl:rotate-180" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m15 19-7-7 7-7" />
                </svg>
            </button>

            @foreach($elements as $element)
                @if(is_string($element))
                    <span aria-hidden="true" class="{{ $cell }} text-slate-500 dark:text-stone-400">…</span>
                @else
                    @foreach($element as $page => $url)
                        @if($page === $paginator->currentPage())
                            <span wire:key="property-page-{{ $page }}" aria-current="page" class="{{ $cell }} bg-[#756254] text-white">{{ $page }}</span>
                        @else
                            <button type="button" wire:key="property-page-{{ $page }}"
                                    wire:click="gotoPage({{ $page }}, '{{ $pageName }}')" wire:loading.attr="disabled"
                                    wire:target="previousPage,nextPage,gotoPage" x-on:click="{{ $scrollToResults }}"
                                    aria-label="{{ $isAr ? 'الذهاب إلى الصفحة '.$page : 'Go to page '.$page }}"
                                    class="{{ $cell }} {{ $button }}">{{ $page }}</button>
                        @endif
                    @endforeach
                @endif
            @endforeach

            <button type="button" aria-label="{{ $isAr ? 'الصفحة التالية' : 'Next page' }}"
                    @disabled(!$paginator->hasMorePages())
                    wire:click="nextPage('{{ $pageName }}')" wire:loading.attr="disabled"
                    wire:target="previousPage,nextPage,gotoPage" x-on:click="{{ $scrollToResults }}"
                    class="{{ $cell }} {{ $button }} border-s border-slate-300 dark:border-stone-600">
                <svg class="size-4 rtl:rotate-180" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7" />
                </svg>
            </button>
        </div>
    </nav>
@endif
