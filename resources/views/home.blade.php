@extends('layouts.app')

@section('title', app()->getLocale() === 'ar' ? $brand->name('ar').' | نصنع الفخامة في كل تفصيلة' : $brand->name('en').' | Crafting Luxury in Every Detail')

@push('meta')
    <script type="application/ld+json">{!! $brand->homepageJsonLd() !!}</script>
@endpush

@section('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />
@endsection

@section('content')
@php($isAr = app()->getLocale() === 'ar')

<!-- Hero Section (Full-Viewport Architectural Luxury Design from demo2) -->
<style>
    #hero-viewport-section {
        min-height: calc(100vh - 5rem);
        min-height: calc(100dvh - 5rem);
    }
    @media (min-width: 768px) {
        #hero-viewport-section {
            height: calc(100vh - 5rem);
            height: calc(100dvh - 5rem);
        }
    }
</style>
<div id="hero-viewport-section" class="relative w-full bg-[#1C1816] text-white overflow-hidden flex flex-col justify-center items-center py-8 sm:py-10">
    <!-- Hero Background Image -->
    <div class="absolute inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=1920&q=80"
             alt="{{ $brand->name() }}"
             class="w-full h-full object-cover object-center">
        <div class="absolute inset-0 bg-gradient-to-b from-[#1C1816]/80 via-[#1C1816]/55 to-[#1C1816]/95"></div>
    </div>

    <!-- Main Hero Center Content -->
    <div class="relative z-10 container mx-auto px-4 lg:px-8 py-6 text-center max-w-4xl my-auto">
        <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/10 text-stone-200 text-xs font-semibold tracking-wider mb-6 border border-white/15 backdrop-blur-md">
            <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
            {{ $isAr ? 'الجيل القادم من المنصات العقارية في اليمن' : 'Next Generation Real Estate Platform in Yemen' }}
        </span>

        <h1 class="text-4xl sm:text-6xl lg:text-7xl font-black text-white leading-[1.08] tracking-tight mb-5">
            {{ $isAr ? 'نصنع الفخامة' : 'Crafting Luxury' }}<br>
            <span class="text-stone-200 font-extrabold text-3xl sm:text-5xl lg:text-6xl block mt-2">
                {{ $isAr ? 'في كل تفصيلة' : 'In Every Detail' }}
            </span>
        </h1>

        <p class="text-xs sm:text-sm lg:text-base text-stone-200/90 mb-8 max-w-2xl mx-auto font-light leading-relaxed">
            {{ __('Explore a wide range of residential and commercial properties with :brand.', ['brand' => $brand->name()]) }}
        </p>

        <!-- Dual Pill CTA Buttons -->
        <div class="flex flex-wrap items-center justify-center gap-3.5 mb-10">
            <a href="{{ route('contact') }}" class="inline-flex items-center justify-center px-8 py-3.5 bg-black/35 hover:bg-black/55 text-white border border-white/30 font-bold text-xs sm:text-sm rounded-full backdrop-blur-md transition-all shadow-md">
                {{ $isAr ? 'تواصل معنا' : 'Contact Us' }}
            </a>
            <a href="#featured-projects" class="inline-flex items-center justify-center gap-2.5 px-8 py-3.5 bg-[#8C7869] hover:bg-[#7A6759] text-white font-bold text-xs sm:text-sm rounded-full shadow-xl transition-all active:scale-95 border border-white/10">
                <span>{{ $isAr ? 'استكشف العقارات' : 'Explore Properties' }}</span>
                <span class="{{ $isAr ? 'rotate-180' : '' }}" aria-hidden="true">&rarr;</span>
            </a>
        </div>

        <p class="text-xs text-stone-300 font-bold mb-3 tracking-wide">
            {{ $isAr ? 'ابحث في عروضنا العقارية' : 'Search Our Properties' }}
        </p>

        <!-- Floating White Pill Search Bar -->
        <div class="w-full max-w-4xl mx-auto">
            <form action="{{ route('property.list') }}" method="GET" class="bg-white rounded-2xl md:rounded-full p-2 shadow-2xl flex flex-col md:flex-row items-stretch md:items-center gap-2 md:gap-0 border border-white/80 text-[#26201D]">
                <!-- Keyword Input -->
                <div class="flex-1 flex items-center gap-3 px-4 min-w-[180px]">
                    <svg class="w-5 h-5 text-stone-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input type="text"
                           name="search"
                           aria-label="{{ $isAr ? 'كلمة البحث' : 'Search keywords' }}"
                           placeholder="{{ $isAr ? 'ابحث عن عقار، مدينة، أو حي...' : 'Search properties, cities, neighborhoods...' }}"
                           class="w-full py-2.5 bg-transparent border-0 focus:ring-0 focus:outline-none text-sm text-[#26201D] placeholder-stone-400">
                </div>

                <!-- Status Select -->
                <div class="relative md:w-44 md:border-s md:border-stone-200 px-2">
                    <select name="status"
                            aria-label="{{ $isAr ? 'نوع العرض' : 'Listing type' }}"
                            class="w-full ps-3 pe-8 py-2.5 bg-transparent border-0 focus:ring-0 focus:outline-none text-sm font-medium text-[#26201D] appearance-none cursor-pointer">
                        <option value="">{{ $isAr ? 'الكل (بيع وإيجار)' : 'All (Sale & Rent)' }}</option>
                        <option value="for_sale">{{ $isAr ? 'للبيع' : 'For Sale' }}</option>
                        <option value="for_rent">{{ $isAr ? 'للإيجار' : 'For Rent' }}</option>
                    </select>
                    <div class="absolute end-4 top-1/2 -translate-y-1/2 pointer-events-none text-stone-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </div>

                <!-- Property Type Select -->
                <div class="relative md:w-48 md:border-s md:border-stone-200 px-2">
                    <select name="property_type"
                            aria-label="{{ $isAr ? 'نوع العقار' : 'Property type' }}"
                            class="w-full ps-3 pe-8 py-2.5 bg-transparent border-0 focus:ring-0 focus:outline-none text-sm font-medium text-[#26201D] appearance-none cursor-pointer">
                        <option value="">{{ $isAr ? 'جميع الأنواع' : 'All Types' }}</option>
                        <option value="Apartment">{{ $isAr ? 'شقة سكنية' : 'Apartment' }}</option>
                        <option value="Villa">{{ $isAr ? 'فيلا فاخرة' : 'Villa' }}</option>
                        <option value="Land">{{ $isAr ? 'أرض سكنية / تجارية' : 'Land / Plot' }}</option>
                        <option value="Commercial">{{ $isAr ? 'عقار تجاري' : 'Commercial' }}</option>
                        <option value="Building">{{ $isAr ? 'عمارة استثمارية' : 'Building' }}</option>
                    </select>
                    <div class="absolute end-4 top-1/2 -translate-y-1/2 pointer-events-none text-stone-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </div>

                <!-- Submit Pill Button -->
                <button type="submit" class="px-8 py-3 bg-[#8C7869] hover:bg-[#7A6759] text-white font-bold text-xs sm:text-sm rounded-xl md:rounded-full shadow-md transition-all active:scale-95 shrink-0 text-center cursor-pointer">
                    {{ $isAr ? 'بحث' : 'Search' }}
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Bottom Statistics Dark Bar (demo2 architectural strip) -->
<div class="relative z-20 w-full bg-[#1C1816] border-y border-white/10 py-8 sm:py-10 shadow-2xl">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-center divide-x divide-white/10 rtl:divide-x-reverse">
            <div class="flex items-center justify-center gap-3 p-2">
                <div class="text-2xl sm:text-4xl font-black text-white font-mono">350+</div>
                <div class="flex flex-col items-start text-start">
                    <div class="w-7 h-7 rounded-lg bg-white/10 flex items-center justify-center text-stone-300 mb-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                    </div>
                    <span class="text-[11px] text-stone-300 font-bold">{{ $isAr ? 'عميل سعيد' : 'Happy Clients' }}</span>
                </div>
            </div>

            <div class="flex items-center justify-center gap-3 p-2">
                <div class="text-2xl sm:text-4xl font-black text-white font-mono">25+</div>
                <div class="flex flex-col items-start text-start">
                    <div class="w-7 h-7 rounded-lg bg-white/10 flex items-center justify-center text-stone-300 mb-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                    </div>
                    <span class="text-[11px] text-stone-300 font-bold">{{ $isAr ? 'عقار موثق' : 'Verified Listings' }}</span>
                </div>
            </div>

            <div class="flex items-center justify-center gap-3 p-2">
                <div class="text-2xl sm:text-4xl font-black text-white font-mono">15+</div>
                <div class="flex flex-col items-start text-start">
                    <div class="w-7 h-7 rounded-lg bg-white/10 flex items-center justify-center text-stone-300 mb-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                    </div>
                    <span class="text-[11px] text-stone-300 font-bold">{{ $isAr ? 'سنة خبرة' : 'Years Experience' }}</span>
                </div>
            </div>

            <div class="flex items-center justify-center gap-3 p-2">
                <div class="text-2xl sm:text-4xl font-black text-white font-mono">400+</div>
                <div class="flex flex-col items-start text-start">
                    <div class="w-7 h-7 rounded-lg bg-white/10 flex items-center justify-center text-stone-300 mb-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                    </div>
                    <span class="text-[11px] text-stone-300 font-bold">{{ $isAr ? 'وحدة سكنية' : 'Housing Units' }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container mx-auto px-4 lg:px-8 py-14">
    <!-- Section 2: Featured Properties ("استثمر في التميز") -->
    <section id="featured-projects" class="mb-20">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-[#8C7869] block mb-1.5">{{ $isAr ? 'مختاراتنا الحصرية' : 'CURATED SELECTION' }}</span>
                <h2 class="text-3xl sm:text-4xl font-black text-[#26201D] dark:text-white tracking-tight">
                    {{ $isAr ? 'استثمر في التميز' : 'Invest in Excellence' }}
                </h2>
                <p class="text-[#6B5D54] dark:text-[#B5A599] text-xs sm:text-sm mt-1 max-w-xl">
                    {{ $isAr ? 'نخبة من العروض العقارية الفاخرة والموثقة لتلبية أعلى مستويات التوقعات.' : 'Handpicked verified luxury properties designed to exceed your highest expectations.' }}
                </p>
            </div>
            <a href="{{ route('property.list') }}" class="inline-flex items-center gap-2 px-6 py-2.5 border border-[#8C7869] text-[#8C7869] dark:text-stone-200 hover:bg-[#8C7869] hover:text-white rounded-full text-xs font-bold transition-all shadow-xs">
                <span>{{ $isAr ? 'جميع العقارات' : 'All Properties' }}</span>
                <span class="{{ $isAr ? 'rotate-180' : '' }}" aria-hidden="true">&rarr;</span>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($featuredProperties as $property)
                <div class="property-card-hover bg-white dark:bg-[#1E1916] rounded-3xl shadow-sm border border-[#EBE6DF] dark:border-[#332A26] overflow-hidden flex flex-col group">
                    <div class="relative aspect-[4/3] w-full overflow-hidden bg-[#F2ECE4] dark:bg-[#2A231F]">
                        <a href="{{ route('property.detail', $property->id) }}" class="block w-full h-full">
                            <img src="{{ $property->image_url }}"
                                 alt="{{ $property->title }}"
                                 decoding="async"
                                 @if(!$loop->first) loading="lazy" @endif
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                        </a>
                        <div class="absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-black/70 via-black/25 to-transparent pointer-events-none"></div>
                        <div class="absolute top-4 start-4 flex gap-1.5 z-10">
                            <span class="px-3.5 py-1 {{ $property->status === 'for_rent' ? 'bg-emerald-600' : 'bg-[#8C7869]' }} text-white text-[11px] font-bold rounded-full shadow-md">
                                {{ $property->status === 'for_rent' ? ($isAr ? 'للإيجار' : 'For Rent') : ($isAr ? 'للبيع' : 'For Sale') }}
                            </span>
                            @if($property->is_featured)
                                <span class="px-2.5 py-1 bg-amber-400 text-[#1E1916] text-[11px] font-black rounded-full shadow-md">
                                    {{ $isAr ? 'مميز' : 'Featured' }}
                                </span>
                            @endif
                        </div>
                        <div class="absolute top-4 end-4 z-10">
                            <span class="px-3 py-1 bg-white/90 dark:bg-black/70 backdrop-blur-md text-[#26201D] dark:text-white text-[11px] font-bold rounded-full shadow-xs">
                                {{ $property->translated_type }}
                            </span>
                        </div>
                        <div class="absolute bottom-3.5 start-4 end-4 flex justify-between items-center z-10">
                            <span class="bg-black/65 backdrop-blur-md text-amber-300 text-xs px-3 py-1 rounded-full font-semibold">
                                <svg class="w-3.5 h-3.5 inline-block align-[-2px]" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0zM19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" /></svg> {{ Str::limit($property->location, 22) }}
                            </span>
                        </div>
                    </div>

                    <div class="p-6 flex-1 flex flex-col justify-between">
                        <div>
                            <div class="text-2xl font-black text-[#26201D] dark:text-amber-300 mb-2">
                                {{ $property->formatted_price }}
                            </div>
                            <h3 dir="auto" class="text-lg font-bold text-[#26201D] dark:text-white mb-2 line-clamp-1 group-hover:text-[#8C7869] dark:group-hover:text-amber-300 transition-colors">
                                <a href="{{ route('property.detail', $property->id) }}">
                                    {{ $property->title }}
                                </a>
                            </h3>
                            <p dir="auto" class="text-[#6B5D54] dark:text-[#B5A599] text-xs sm:text-sm mb-5 line-clamp-2 leading-relaxed">
                                {{ $property->description }}
                            </p>
                        </div>

                        <div>
                            <div class="grid grid-cols-3 gap-2 text-center text-xs text-[#4A403A] dark:text-[#D5C9BF] py-3 border-t border-[#EBE6DF] dark:border-[#332A26] mb-4">
                                <div>
                                    <span class="block text-[#8C7869] text-[10px]">{{ $isAr ? 'الغرف' : 'Beds' }}</span>
                                    <span class="font-bold">{{ $property->bedrooms ?? '—' }}</span>
                                </div>
                                <div class="border-x border-[#EBE6DF] dark:border-[#332A26]">
                                    <span class="block text-[#8C7869] text-[10px]">{{ $isAr ? 'الحمامات' : 'Baths' }}</span>
                                    <span class="font-bold">{{ $property->bathrooms ?? '—' }}</span>
                                </div>
                                <div>
                                    <span class="block text-[#8C7869] text-[10px]">{{ $isAr ? 'المساحة' : 'Area' }}</span>
                                    <span class="font-bold">{{ $property->area_sqft ? number_format($property->area_sqft).' '.($isAr ? 'م²' : 'm²') : '—' }}</span>
                                </div>
                            </div>

                            <a href="{{ route('property.detail', $property->id) }}"
                               class="w-full inline-flex items-center justify-center gap-2 py-3 px-4 bg-[#8C7869] hover:bg-[#7A6759] text-white rounded-xl font-bold text-xs shadow-md hover:shadow-[#8C7869]/25 transition-all">
                                <span>{{ $isAr ? 'عرض التفاصيل والحجز' : 'View Details & Book' }}</span>
                                <span class="{{ $isAr ? 'rotate-180' : '' }}" aria-hidden="true">&rarr;</span>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-16 bg-[#F2ECE4]/50 dark:bg-[#1E1916] rounded-3xl border border-dashed border-[#D9D2C9] dark:border-[#332A26]">
                    <p class="text-[#6B5D54] dark:text-[#B5A599] text-sm font-medium">{{ $isAr ? 'لا توجد عقارات مميزة حالياً.' : 'No featured properties available.' }}</p>
                </div>
            @endforelse
        </div>
    </section>

    {{-- Section 3: Browse by Property Type and City (live DB counts) --}}
    @if($browseTypes->isNotEmpty() || $browseAreas->isNotEmpty())
    <section class="mb-20 grid grid-cols-1 lg:grid-cols-5 gap-6" aria-labelledby="browse-heading">
        <h2 id="browse-heading" class="sr-only">{{ $isAr ? 'تصفح العقارات' : 'Browse properties' }}</h2>

        @if($browseTypes->isNotEmpty())
        <div class="lg:col-span-3 bg-white dark:bg-[#1E1916] rounded-3xl border border-[#EBE6DF] dark:border-[#332A26] p-6 sm:p-8 shadow-sm">
            <h3 class="text-xl font-black text-[#26201D] dark:text-white mb-1">{{ $isAr ? 'تصفح حسب نوع العقار' : 'Browse by property type' }}</h3>
            <p class="text-sm text-[#6B5D54] dark:text-[#B5A599] mb-6">{{ $isAr ? 'اختر النوع المناسب لاحتياجك' : 'Pick the kind of place you need' }}</p>
            <ul class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                @foreach($browseTypes as $type)
                    <li>
                        <a href="{{ route('property.list', ['property_type' => $type['value']]) }}"
                           class="flex items-center justify-between gap-2 h-full rounded-2xl border border-[#EBE6DF] dark:border-[#332A26] bg-[#FAF8F5] dark:bg-[#26201D]/60 px-4 py-3.5 hover:border-[#8C7869] hover:bg-[#F2ECE4] dark:hover:bg-[#332A26] transition-colors group">
                            <span class="text-sm font-bold text-[#26201D] dark:text-[#EBE6DF] group-hover:text-[#8C7869] dark:group-hover:text-amber-300">{{ $type['label'] }}</span>
                            <span class="shrink-0 min-w-7 text-center text-xs font-black text-[#26201D] dark:text-amber-300 bg-[#E5DCD0] dark:bg-[#3A302B] rounded-full px-2 py-0.5">{{ $type['count'] }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
        @endif

        @if($browseAreas->isNotEmpty())
        <div class="lg:col-span-2 bg-gradient-to-br from-[#26201D] to-[#3A302B] text-white rounded-3xl p-6 sm:p-8 shadow-sm border border-[#3A302B]">
            <h3 class="text-xl font-black mb-1">{{ $isAr ? 'تصفح حسب المدينة' : 'Browse by city' }}</h3>
            <p class="text-sm text-[#D5C9BF] mb-6">{{ $isAr ? 'العروض المتاحة الآن في كل مدينة' : 'Listings available now in each city' }}</p>
            <ul class="space-y-2.5">
                @foreach($browseAreas as $area)
                    <li>
                        <a href="{{ route('property.list', ['search' => $area['name']]) }}"
                           class="flex items-center justify-between gap-3 rounded-2xl bg-white/10 hover:bg-white/20 px-4 py-3 transition-colors">
                            <span class="font-bold">{{ $area['name'] }}</span>
                            <span class="text-xs font-semibold text-amber-300">{{ $area['count'] }} {{ $isAr ? 'عقار' : ($area['count'] === 1 ? 'listing' : 'listings') }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
        @endif
    </section>
    @endif

    <!-- Section 4: Why Choose Us Editorial Split (demo2 luxury showcase + floating badges) -->
    <section class="mb-20">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-[#8C7869] block mb-2">{{ $isAr ? 'لماذا نحن؟' : 'WHY CHOOSE US' }}</span>
                <h2 class="text-3xl sm:text-4xl font-black text-[#26201D] dark:text-white leading-tight mb-4">
                    {{ __('Why Choose :brand?', ['brand' => $brand->name()]) }}
                </h2>
                <p class="text-[#6B5D54] dark:text-[#B5A599] text-xs sm:text-sm leading-relaxed mb-8">
                    {{ __('We provide comprehensive real estate management and marketing solutions') }}
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="p-5 rounded-2xl bg-white dark:bg-[#1E1916] border border-[#EBE6DF] dark:border-[#332A26] shadow-xs">
                        <div class="w-10 h-10 rounded-xl bg-[#8C7869] text-white flex items-center justify-center mb-3">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                        </div>
                        <h3 class="text-sm font-bold text-[#26201D] dark:text-white mb-1">{{ __('Verified Listings') }}</h3>
                        <p class="text-xs text-[#6B5D54] dark:text-[#B5A599] leading-relaxed">{{ __('Every listing is reviewed and validated for maximum security and peace of mind.') }}</p>
                    </div>

                    <div class="p-5 rounded-2xl bg-white dark:bg-[#1E1916] border border-[#EBE6DF] dark:border-[#332A26] shadow-xs">
                        <div class="w-10 h-10 rounded-xl bg-[#8C7869] text-white flex items-center justify-center mb-3">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 008 11a4 4 0 118 0c0 1.017-.07 2.019-.203 3m-2.118 6.844A21.88 21.88 0 0015.171 17m3.839 1.132c.645-2.266.99-4.659.99-7.132A8 8 0 008 4.07M3 15.364c.64-1.319 1-2.8 1-4.364 0-1.457.39-2.823 1.07-4" /></svg>
                        </div>
                        <h3 class="text-sm font-bold text-[#26201D] dark:text-white mb-1">{{ $isAr ? 'الثقة والشفافية' : 'Trust & Transparency' }}</h3>
                        <p class="text-xs text-[#6B5D54] dark:text-[#B5A599] leading-relaxed">{{ $isAr ? 'نضع رضا العميل أولاً عبر التعامل الشفاف والموثوق في كافة المراحل.' : 'Putting clients first with transparent and trustworthy operations.' }}</p>
                    </div>

                    <div class="p-5 rounded-2xl bg-white dark:bg-[#1E1916] border border-[#EBE6DF] dark:border-[#332A26] shadow-xs">
                        <div class="w-10 h-10 rounded-xl bg-[#8C7869] text-white flex items-center justify-center mb-3">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.25 3v1.5M4.5 8.25H3m18 0h-1.5M4.5 12H3m18 0h-1.5m-15 3.75H3m18 0h-1.5M8.25 19.5V21M12 3v1.5m0 15V21m3.75-18v1.5m0 15V21m-9-1.5h10.5a2.25 2.25 0 002.25-2.25V6.75a2.25 2.25 0 00-2.25-2.25H6.75A2.25 2.25 0 004.5 6.75v10.5a2.25 2.25 0 002.25 2.25zm.75-12h9v9h-9v-9z" /></svg>
                        </div>
                        <h3 class="text-sm font-bold text-[#26201D] dark:text-white mb-1">{{ __('Smart Solutions') }}</h3>
                        <p class="text-xs text-[#6B5D54] dark:text-[#B5A599] leading-relaxed">{{ __('Interactive virtual tours, 3D property models and expert valuations.') }}</p>
                    </div>

                    <div class="p-5 rounded-2xl bg-white dark:bg-[#1E1916] border border-[#EBE6DF] dark:border-[#332A26] shadow-xs">
                        <div class="w-10 h-10 rounded-xl bg-[#8C7869] text-white flex items-center justify-center mb-3">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                        </div>
                        <h3 class="text-sm font-bold text-[#26201D] dark:text-white mb-1">{{ __('Seamless Experience') }}</h3>
                        <p class="text-xs text-[#6B5D54] dark:text-[#B5A599] leading-relaxed">{{ __('Effortless search, direct agent communication and automated bookings.') }}</p>
                    </div>
                </div>
            </div>

            <!-- Right Showcase Image with Floating Badges -->
            <div class="relative">
                <div class="rounded-3xl overflow-hidden shadow-2xl border border-[#EBE6DF] dark:border-[#332A26]">
                    <img src="https://images.unsplash.com/photo-1600566752355-35792bedcfea?auto=format&fit=crop&w=900&q=80"
                         alt="{{ $isAr ? 'تصميم داخلي فاخر' : 'Luxury Interior Showcase' }}"
                         loading="lazy"
                         class="w-full h-[460px] object-cover">
                </div>

                <div class="absolute top-6 end-6 bg-white/95 dark:bg-[#1E1916]/95 backdrop-blur-md px-4 py-2.5 rounded-2xl shadow-xl border border-white/50 dark:border-[#332A26] flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-[#8C7869] text-white flex items-center justify-center font-bold text-xs">ISO</div>
                    <div>
                        <p class="text-xs font-bold text-[#26201D] dark:text-white">{{ $isAr ? 'جودة معتمدة' : 'Certified Quality' }}</p>
                        <p class="text-[10px] text-[#8C7869]">ISO 9001</p>
                    </div>
                </div>

                <div class="absolute bottom-6 start-6 bg-white/95 dark:bg-[#1E1916]/95 backdrop-blur-md p-4 rounded-2xl shadow-xl border border-white/50 dark:border-[#332A26] flex items-center gap-4">
                    <div class="text-2xl font-black text-[#26201D] dark:text-white font-mono">98%</div>
                    <div class="text-xs">
                        <div class="flex text-amber-500 mb-0.5" aria-hidden="true">★★★★★</div>
                        <p class="font-bold text-[#4A403A] dark:text-stone-300 text-[11px]">{{ $isAr ? 'نسبة رضا العملاء' : 'Client Satisfaction' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 5: About Brand Story ("أكثر من مجرد عقار" from demo2) -->
    <section class="mb-20">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="order-2 lg:order-1 rounded-3xl overflow-hidden shadow-xl border border-[#EBE6DF] dark:border-[#332A26]">
                <img src="https://images.unsplash.com/photo-1600585154526-990dced4db0d?auto=format&fit=crop&w=900&q=80"
                     alt="{{ $brand->name() }}"
                     loading="lazy"
                     class="w-full h-[420px] object-cover">
            </div>

            <div class="order-1 lg:order-2">
                <span class="text-xs font-bold uppercase tracking-widest text-[#8C7869] block mb-2">{{ $isAr ? 'قصتنا ورؤيتنا' : 'OUR STORY' }}</span>
                <h2 class="text-3xl sm:text-4xl font-black text-[#26201D] dark:text-white leading-tight mb-4">
                    {{ $isAr ? $brand->name('ar').'.. أكثر من مجرد عقار' : $brand->name('en').'.. More Than Real Estate' }}
                </h2>
                <p class="text-[#6B5D54] dark:text-[#B5A599] text-xs sm:text-sm leading-relaxed mb-6">
                    {{ $isAr ? 'نعيد تعريف تجربة التملك والاستثمار وإدارة الأملاك في اليمن، حيث ندمج بين التكنولوجيا العقارية الحديثة والشفافية الكاملة لنقدم تجربة سلسة وموثوقة للجميع.' : 'We are redefining property ownership, investment, and management in Yemen by fusing modern real estate technology with complete transparency.' }}
                </p>

                <div class="space-y-3 mb-8">
                    <div class="p-3.5 rounded-2xl bg-white dark:bg-[#1E1916] border border-[#EBE6DF] dark:border-[#332A26] flex items-center justify-between text-xs font-bold text-[#26201D] dark:text-stone-200 shadow-xs">
                        <span>• {{ $isAr ? 'الرؤية والهدف' : 'Vision & Goals' }}</span>
                        <span class="text-[#8C7869]" aria-hidden="true">{{ $isAr ? '←' : '→' }}</span>
                    </div>
                    <div class="p-3.5 rounded-2xl bg-white dark:bg-[#1E1916] border border-[#EBE6DF] dark:border-[#332A26] flex items-center justify-between text-xs font-bold text-[#26201D] dark:text-stone-200 shadow-xs">
                        <span>• {{ $isAr ? 'الابتكار والحلول الذكية' : 'Innovation & Smart Solutions' }}</span>
                        <span class="text-[#8C7869]" aria-hidden="true">{{ $isAr ? '←' : '→' }}</span>
                    </div>
                    <div class="p-3.5 rounded-2xl bg-white dark:bg-[#1E1916] border border-[#EBE6DF] dark:border-[#332A26] flex items-center justify-between text-xs font-bold text-[#26201D] dark:text-stone-200 shadow-xs">
                        <span>• {{ $isAr ? 'الشغف والاستدامة' : 'Passion & Sustainability' }}</span>
                        <span class="text-[#8C7869]" aria-hidden="true">{{ $isAr ? '←' : '→' }}</span>
                    </div>
                </div>

                <div class="flex items-center gap-4 flex-wrap">
                    <a href="{{ route('about') }}" class="px-6 py-2.5 rounded-full bg-[#8C7869] hover:bg-[#7A6759] text-white text-xs font-bold shadow-md transition-all">
                        {{ $isAr ? 'تعرف على المزيد عنا' : 'Learn More About Us' }}
                    </a>
                    <a href="{{ route('services') }}" class="text-xs font-bold text-[#8C7869] dark:text-stone-200 hover:underline">
                        {{ $isAr ? 'استكشف خدماتنا ↗' : 'Explore Our Services ↗' }}
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 6: Interactive Property Map -->
    <section class="mb-20">
        <div class="text-center max-w-2xl mx-auto mb-8">
            <span class="text-xs font-bold uppercase tracking-widest text-[#8C7869] block mb-1.5">{{ $isAr ? 'استكشاف جغرافي' : 'GEOGRAPHIC EXPLORER' }}</span>
            <h2 class="text-2xl sm:text-3xl font-black text-[#26201D] dark:text-white mb-2">{{ __('Interactive Property Map') }}</h2>
            <p class="text-[#6B5D54] dark:text-[#B5A599] text-sm sm:text-base">{{ __('Explore listings geographically across cities and neighborhoods') }}</p>
        </div>
        <div class="rounded-3xl overflow-hidden shadow-lg border border-[#EBE6DF] dark:border-[#332A26]">
            <x-property-map :properties="$mapProperties" />
        </div>
    </section>

    {{-- Section 7: Owners and seekers request flows --}}
    <section class="mb-20 grid grid-cols-1 md:grid-cols-2 gap-6" aria-label="{{ $isAr ? 'خدمات للملاك والباحثين' : 'For owners and seekers' }}">
        <div class="rounded-3xl bg-[#1E1916] text-white p-8 flex flex-col justify-between gap-6 border border-[#332A26] shadow-md">
            <div>
                <h2 class="text-2xl font-black mb-2">{{ $isAr ? 'لديك عقار للبيع أو الإيجار؟' : 'Have a property to sell or rent?' }}</h2>
                <p class="text-[#D5C9BF] text-sm leading-relaxed">{{ $isAr ? 'أضف إعلانك مع الصور والسعر والموقع، ويراجعه فريقنا قبل النشر.' : 'Add your listing with photos, price and location; our team reviews it before it goes live.' }}</p>
            </div>
            <a href="{{ route('property.submit') }}" class="self-start inline-flex items-center gap-2 rounded-full bg-white text-[#26201D] px-6 py-3 text-sm font-bold hover:bg-[#F2ECE4] transition-colors">
                {{ $isAr ? 'أضف عقارك' : 'List your property' }}
            </a>
        </div>
        <div class="rounded-3xl bg-[#F2ECE4] dark:bg-[#26201D] p-8 flex flex-col justify-between gap-6 border border-[#E5DCD0] dark:border-[#3A302B] shadow-sm">
            <div>
                <h2 class="text-2xl font-black text-[#26201D] dark:text-white mb-2">{{ $isAr ? 'لم تجد ما تبحث عنه؟' : "Can't find what you need?" }}</h2>
                <p class="text-[#5A4B40] dark:text-[#D5C9BF] text-sm leading-relaxed">{{ $isAr ? 'أخبرنا بالنوع والمدينة والميزانية، وسنتواصل معك بالعروض المناسبة.' : 'Tell us the type, city and budget, and we will contact you with matching listings.' }}</p>
            </div>
            <a href="{{ route('property.request') }}" class="self-start inline-flex items-center gap-2 rounded-full bg-[#8C7869] hover:bg-[#7A6759] text-white px-6 py-3 text-sm font-bold transition-colors">
                {{ $isAr ? 'اطلب عقاراً' : 'Request a property' }}
            </a>
        </div>
    </section>

    <!-- Section 8: Client Testimonials ("يقولون عن تجربتهم" from demo2) -->
    <section class="mb-20">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="text-xs font-bold uppercase tracking-widest text-[#8C7869] block mb-1.5">{{ $isAr ? 'شهادات نعتز بها' : 'CLIENT TESTIMONIALS' }}</span>
            <h2 class="text-3xl sm:text-4xl font-black text-[#26201D] dark:text-white mb-2">
                {{ $isAr ? 'يقولون عن تجربتهم' : 'What Our Clients Say' }}
            </h2>
            <p class="text-[#6B5D54] dark:text-[#B5A599] text-xs sm:text-sm">
                {{ $isAr ? 'انطباعات وآراء عملائنا الذين وثقوا في منصتنا وخدماتنا العقارية.' : 'Feedback and experiences from clients who trusted our real estate platform.' }}
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="p-6 rounded-3xl bg-white dark:bg-[#1E1916] border border-[#EBE6DF] dark:border-[#332A26] shadow-sm flex flex-col justify-between">
                <div class="mb-4">
                    <div class="text-amber-500 mb-3 text-sm" aria-hidden="true">★★★★★</div>
                    <p class="text-xs sm:text-sm text-[#4A403A] dark:text-stone-300 leading-relaxed">
                        {{ $isAr ? '"تجربة البحث والحجز عبر المنصة كانت ممتازة جداً. الدقة في المعلومات والصور الواقعية سهّلت علينا اتخاذ القرار الاستثماري بثقة."' : '"The search and booking experience was outstanding. Accurate details and verified photos made our investment decision effortless."' }}
                    </p>
                </div>
                <div class="flex items-center gap-3 pt-4 border-t border-[#EBE6DF] dark:border-[#332A26]">
                    <div class="w-9 h-9 rounded-full bg-[#8C7869] text-white flex items-center justify-center font-bold text-xs">{{ $isAr ? 'ع' : 'A' }}</div>
                    <div>
                        <h4 class="text-xs font-bold text-[#26201D] dark:text-white">{{ $isAr ? 'عبدالله باوزير' : 'Abdullah Bawazir' }}</h4>
                        <p class="text-[10px] text-[#8C7869]">{{ $isAr ? 'مستثمر عقاري' : 'Real Estate Investor' }}</p>
                    </div>
                </div>
            </div>

            <div class="p-6 rounded-3xl bg-white dark:bg-[#1E1916] border border-[#EBE6DF] dark:border-[#332A26] shadow-sm flex flex-col justify-between">
                <div class="mb-4">
                    <div class="text-amber-500 mb-3 text-sm" aria-hidden="true">★★★★★</div>
                    <p class="text-xs sm:text-sm text-[#4A403A] dark:text-stone-300 leading-relaxed">
                        {{ $isAr ? '"خدمة العملاء والشفافية في التعامل كانت رائعة. تمكنا من معاينة العقار وتوقيع العقد بسلاسة تامة وبأقل وقت."' : '"Customer care and transparency were exceptional. We viewed the property and finalized our lease smoothly in record time."' }}
                    </p>
                </div>
                <div class="flex items-center gap-3 pt-4 border-t border-[#EBE6DF] dark:border-[#332A26]">
                    <div class="w-9 h-9 rounded-full bg-[#8C7869] text-white flex items-center justify-center font-bold text-xs">{{ $isAr ? 'س' : 'S' }}</div>
                    <div>
                        <h4 class="text-xs font-bold text-[#26201D] dark:text-white">{{ $isAr ? 'سارة العمودي' : 'Sara Al-Amoudi' }}</h4>
                        <p class="text-[10px] text-[#8C7869]">{{ $isAr ? 'مالكة فيلا سكنية' : 'Villa Owner' }}</p>
                    </div>
                </div>
            </div>

            <div class="p-6 rounded-3xl bg-white dark:bg-[#1E1916] border border-[#EBE6DF] dark:border-[#332A26] shadow-sm flex flex-col justify-between">
                <div class="mb-4">
                    <div class="text-amber-500 mb-3 text-sm" aria-hidden="true">★★★★★</div>
                    <p class="text-xs sm:text-sm text-[#4A403A] dark:text-stone-300 leading-relaxed">
                        {{ $isAr ? '"لوحة التحكم الخاصة بالملاك وإدارة العقود والصيانة وفرت علينا الكثير من الجهد والتكاليف. منصة احترافية بكل معنى الكلمة."' : '"The landlord dashboard for leases, rent, and maintenance saved us enormous time and effort. Truly a professional platform."' }}
                    </p>
                </div>
                <div class="flex items-center gap-3 pt-4 border-t border-[#EBE6DF] dark:border-[#332A26]">
                    <div class="w-9 h-9 rounded-full bg-[#8C7869] text-white flex items-center justify-center font-bold text-xs">{{ $isAr ? 'ف' : 'F' }}</div>
                    <div>
                        <h4 class="text-xs font-bold text-[#26201D] dark:text-white">{{ $isAr ? 'م. فيصل الكثيري' : 'Eng. Faisal Al-Kathiri' }}</h4>
                        <p class="text-[10px] text-[#8C7869]">{{ $isAr ? 'مالك ومطور عقاري' : 'Property Developer' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if($latestNews->isNotEmpty())
    <section class="mb-12" aria-labelledby="news-heading">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-[#8C7869] block mb-1.5">{{ $isAr ? 'رؤى السوق' : 'MARKET INSIGHTS' }}</span>
                <h2 id="news-heading" class="text-2xl sm:text-3xl font-black text-[#26201D] dark:text-white mb-2">{{ $isAr ? 'أحدث الأخبار والأدلة العقارية' : 'Latest news and guides' }}</h2>
                <p class="text-[#6B5D54] dark:text-[#B5A599] text-sm sm:text-base">{{ $isAr ? 'نصائح السوق والتملك والإيجار' : 'Market insight, buying and renting advice' }}</p>
            </div>
            <a href="{{ route('news') }}" class="inline-flex items-center gap-2 px-5 py-2 border border-[#8C7869] text-[#8C7869] dark:text-stone-200 hover:bg-[#8C7869] hover:text-white rounded-full text-xs font-bold transition-all">
                <span>{{ $isAr ? 'كل الأخبار' : 'All news' }}</span>
                <span class="{{ $isAr ? 'rotate-180' : '' }}" aria-hidden="true">&rarr;</span>
            </a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($latestNews as $article)
                <article class="property-card-hover bg-white dark:bg-[#1E1916] rounded-3xl border border-[#EBE6DF] dark:border-[#332A26] overflow-hidden shadow-sm flex flex-col group">
                    @if($article->image_src)
                        <img src="{{ $article->image_src }}" alt="" loading="lazy" decoding="async" width="640" height="360" class="w-full h-44 object-cover group-hover:scale-105 transition-transform duration-500">
                    @endif
                    <div class="p-6 flex flex-col gap-3 flex-1">
                        <time datetime="{{ $article->published_at?->toDateString() }}" class="text-xs font-semibold text-[#8C7869]">{{ $article->published_at?->translatedFormat('j F Y') }}</time>
                        <h3 class="text-lg font-bold text-[#26201D] dark:text-white leading-snug line-clamp-2 group-hover:text-[#8C7869] dark:group-hover:text-amber-300 transition-colors">
                            <a href="{{ route('news.detail', $article->slug) }}" class="after:absolute after:inset-0 relative">{{ $article->title }}</a>
                        </h3>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
    @endif
</div>
@endsection
