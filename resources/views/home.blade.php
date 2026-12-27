@extends('layouts.app')

@section('title', app()->getLocale() === 'ar' ? $brand->name('ar').' | عقارات في اليمن' : $brand->name('en').' | Properties in Yemen')

@push('meta')
    <script type="application/ld+json">{!! $brand->homepageJsonLd() !!}</script>
@endpush

@section('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />
@endsection

@section('content')
<div class="container mx-auto px-4 lg:px-8 py-8">
    <!-- Hero Banner & Smart Search -->
    <div class="relative overflow-hidden rounded-[2rem] bg-[#1E1916] text-white shadow-2xl mb-14 border border-[#332A26]">
        <div class="absolute inset-0 bg-gradient-to-br from-[#26201D] via-[#1C1714] to-[#120F0E] opacity-95"></div>
        <div class="absolute -top-28 -end-28 w-[28rem] h-[28rem] bg-[#8C7869]/25 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-28 -start-28 w-96 h-96 bg-amber-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 max-w-5xl mx-auto px-6 py-14 sm:px-10 sm:py-20 lg:py-24 text-center">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/10 text-[#E5DCD0] text-xs font-semibold tracking-wider mb-6 border border-white/15 backdrop-blur-sm">
                <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                {{ app()->getLocale() === 'ar' ? 'الجيل القادم من المنصات العقارية' : 'Next Generation Real Estate Platform' }}
            </span>
            <h1 class="text-3xl sm:text-5xl lg:text-6xl font-black tracking-tight leading-[1.15] mb-5 text-white">
                {{ __('Find Your Dream Property in Yemen & Beyond') }}
            </h1>
            <p class="text-base sm:text-lg text-[#D5C9BF] mb-10 max-w-2xl mx-auto font-normal leading-relaxed">
                {{ __('Explore a wide range of residential and commercial properties with :brand.', ['brand' => $brand->name()]) }}
            </p>

            <!-- Floating Search Card -->
            <form action="{{ route('property.list') }}" method="GET" class="bg-white/95 dark:bg-[#1E1916]/95 backdrop-blur-xl p-2.5 sm:p-3 rounded-2xl shadow-2xl text-[#26201D] dark:text-white flex flex-col md:flex-row gap-2 ring-1 ring-white/20 dark:ring-[#3A312C] items-stretch md:items-center">
                <!-- Keyword Input -->
                <div class="flex-1 relative">
                    <div class="absolute start-3.5 top-1/2 -translate-y-1/2 text-[#8C7869] pointer-events-none">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input type="text" name="search"
                           aria-label="{{ app()->getLocale() === 'ar' ? 'كلمة البحث' : 'Search keywords' }}"
                           placeholder="{{ app()->getLocale() === 'ar' ? 'ابحث عن عقار، مدينة، أو حي...' : 'Search properties, cities, neighborhoods...' }}"
                           class="w-full ps-10 pe-4 py-3.5 bg-[#FAF8F5] dark:bg-[#2A231F] border-0 rounded-xl focus:ring-2 focus:ring-[#8C7869] focus:outline-none text-sm text-[#26201D] dark:text-white placeholder-[#8C7869] dark:placeholder-[#A6978B] transition-all">
                </div>

                <!-- Status Select -->
                <div class="relative md:w-44 group">
                    <select name="status" aria-label="{{ app()->getLocale() === 'ar' ? 'نوع العرض' : 'Listing type' }}"
                            class="w-full ps-3.5 pe-9 py-3.5 bg-[#FAF8F5] dark:bg-[#2A231F] border-0 rounded-xl focus:ring-2 focus:ring-[#8C7869] focus:outline-none text-sm text-[#26201D] dark:text-white appearance-none cursor-pointer transition-all">
                        <option value="">{{ app()->getLocale() === 'ar' ? 'الكل (بيع وإيجار)' : 'All (Sale & Rent)' }}</option>
                        <option value="for_sale">{{ app()->getLocale() === 'ar' ? 'للبيع' : 'For Sale' }}</option>
                        <option value="for_rent">{{ app()->getLocale() === 'ar' ? 'للإيجار' : 'For Rent' }}</option>
                    </select>
                    <div class="absolute end-3 top-1/2 -translate-y-1/2 pointer-events-none text-[#8C7869]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </div>

                <!-- Property Type Select -->
                <div class="relative md:w-48 group">
                    <select name="property_type" aria-label="{{ app()->getLocale() === 'ar' ? 'نوع العقار' : 'Property type' }}"
                            class="w-full ps-3.5 pe-9 py-3.5 bg-[#FAF8F5] dark:bg-[#2A231F] border-0 rounded-xl focus:ring-2 focus:ring-[#8C7869] focus:outline-none text-sm text-[#26201D] dark:text-white appearance-none cursor-pointer transition-all">
                        <option value="">{{ app()->getLocale() === 'ar' ? 'جميع الأنواع' : 'All Types' }}</option>
                        <option value="Apartment">{{ app()->getLocale() === 'ar' ? 'شقة سكنية' : 'Apartment' }}</option>
                        <option value="Villa">{{ app()->getLocale() === 'ar' ? 'فيلا فاخرة' : 'Villa' }}</option>
                        <option value="Land">{{ app()->getLocale() === 'ar' ? 'أرض سكنية / تجارية' : 'Land / Plot' }}</option>
                        <option value="Commercial">{{ app()->getLocale() === 'ar' ? 'عقار تجاري' : 'Commercial' }}</option>
                        <option value="Building">{{ app()->getLocale() === 'ar' ? 'عمارة استثمارية' : 'Building' }}</option>
                    </select>
                    <div class="absolute end-3 top-1/2 -translate-y-1/2 pointer-events-none text-[#8C7869]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit"
                        class="px-8 py-3.5 bg-[#26201D] hover:bg-[#3A302B] dark:bg-[#8C7869] dark:hover:bg-[#7A6759] text-white font-bold rounded-xl shadow-lg transition-all flex items-center justify-center gap-2 text-sm shrink-0 active:scale-95 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <span>{{ app()->getLocale() === 'ar' ? 'بحث' : 'Search' }}</span>
                </button>
            </form>

            <!-- Quick Filter Pills -->
            <div class="mt-6 flex flex-wrap items-center justify-center gap-2 text-xs">
                <a href="{{ route('property.list', ['property_type' => 'Apartment']) }}" class="px-4 py-1.5 rounded-full bg-white/10 hover:bg-white/20 text-[#E5DCD0] border border-white/10 transition-colors">{{ app()->getLocale() === 'ar' ? 'شقق سكنية' : 'Apartments' }}</a>
                <a href="{{ route('property.list', ['property_type' => 'Villa']) }}" class="px-4 py-1.5 rounded-full bg-white/10 hover:bg-white/20 text-[#E5DCD0] border border-white/10 transition-colors">{{ app()->getLocale() === 'ar' ? 'فلل فاخرة' : 'Villas' }}</a>
                <a href="{{ route('property.list', ['property_type' => 'Land']) }}" class="px-4 py-1.5 rounded-full bg-white/10 hover:bg-white/20 text-[#E5DCD0] border border-white/10 transition-colors">{{ app()->getLocale() === 'ar' ? 'أراضي' : 'Land' }}</a>
                <a href="{{ route('property.list', ['property_type' => 'Commercial']) }}" class="px-4 py-1.5 rounded-full bg-white/10 hover:bg-white/20 text-[#E5DCD0] border border-white/10 transition-colors">{{ app()->getLocale() === 'ar' ? 'عقارات تجارية' : 'Commercial' }}</a>
            </div>
        </div>
    </div>

    <!-- Featured Properties Grid -->
    <section class="mb-16">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-[#8C7869] block mb-1.5">{{ app()->getLocale() === 'ar' ? 'مختاراتنا الحصرية' : 'CURATED SELECTION' }}</span>
                <h2 class="text-2xl sm:text-3xl font-black text-[#26201D] dark:text-white mb-2">{{ app()->getLocale() === 'ar' ? 'عقارات مميزة ومختارة' : 'Featured Properties' }}</h2>
                <p class="text-[#6B5D54] dark:text-[#B5A599] text-sm sm:text-base">{{ app()->getLocale() === 'ar' ? 'استكشف نخبة العروض العقارية المفحوصة والموثقة' : 'Explore our handpicked verified premium listings' }}</p>
            </div>
            <a href="{{ route('property.list') }}" class="inline-flex items-center gap-2 text-sm font-bold text-[#26201D] dark:text-[#E5DCD0] hover:text-[#8C7869] dark:hover:text-amber-300 transition-colors">
                <span>{{ app()->getLocale() === 'ar' ? 'عرض كافة العقارات' : 'Browse All Properties' }}</span>
                <span class="{{ app()->getLocale() === 'ar' ? 'rotate-180' : '' }}" aria-hidden="true">&rarr;</span>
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
                        <div class="absolute top-3.5 start-3.5 flex gap-1.5 z-10">
                            <span class="px-3 py-1 {{ $property->status === 'for_rent' ? 'bg-emerald-600' : 'bg-[#26201D]' }} text-white text-xs font-bold rounded-full shadow-md">
                                {{ $property->status === 'for_rent' ? (app()->getLocale() === 'ar' ? 'للإيجار' : 'For Rent') : (app()->getLocale() === 'ar' ? 'للبيع' : 'For Sale') }}
                            </span>
                            @if($property->is_featured)
                                <span class="px-2.5 py-1 bg-amber-400 text-[#1E1916] text-xs font-black rounded-full shadow-md">
                                    {{ app()->getLocale() === 'ar' ? 'مميز' : 'Featured' }}
                                </span>
                            @endif
                        </div>
                        <div class="absolute bottom-3.5 start-3.5 end-3.5 flex justify-between items-center z-10">
                            <span class="bg-black/65 backdrop-blur-md text-white text-xs px-3 py-1 rounded-full font-medium">
                                {{ $property->translated_type }}
                            </span>
                            <span class="bg-black/65 backdrop-blur-md text-amber-300 text-xs px-3 py-1 rounded-full font-semibold">
                                <svg class="w-3.5 h-3.5 inline-block align-[-2px]" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0zM19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" /></svg> {{ Str::limit($property->location, 20) }}
                            </span>
                        </div>
                    </div>

                    <div class="p-6 flex-1 flex flex-col justify-between">
                        <div>
                            <div class="flex items-baseline justify-between mb-2">
                                <div class="text-2xl font-black text-[#26201D] dark:text-amber-300">
                                    {{ $property->formatted_price }}
                                </div>
                            </div>
                            <h3 dir="auto" class="text-lg font-bold text-[#26201D] dark:text-white mb-2 line-clamp-1 group-hover:text-[#8C7869] dark:group-hover:text-amber-300 transition-colors">
                                <a href="{{ route('property.detail', $property->id) }}">
                                    {{ $property->title }}
                                </a>
                            </h3>
                            <p dir="auto" class="text-[#6B5D54] dark:text-[#B5A599] text-sm mb-5 line-clamp-2 leading-relaxed">
                                {{ $property->description }}
                            </p>
                        </div>

                        <div>
                            <div class="grid grid-cols-3 gap-2 text-center text-xs text-[#4A403A] dark:text-[#D5C9BF] py-3 border border-[#EBE6DF] dark:border-[#332A26] bg-[#FAF8F5] dark:bg-[#26201D]/60 rounded-2xl px-2 mb-4">
                                <div>
                                    <span class="block text-[#8C7869] text-[10px]">{{ app()->getLocale() === 'ar' ? 'الغرف' : 'Beds' }}</span>
                                    <span class="font-bold inline-flex items-center gap-1"><svg class="w-4 h-4 shrink-0 text-[#8C7869]" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 18v-5a2 2 0 012-2h14a2 2 0 012 2v5m0 0v2m0-2H3m0 0v2m3.5-10V8a2 2 0 012-2h7a2 2 0 012 2v2" /></svg> {{ $property->bedrooms ?? '—' }}</span>
                                </div>
                                <div>
                                    <span class="block text-[#8C7869] text-[10px]">{{ app()->getLocale() === 'ar' ? 'الحمامات' : 'Baths' }}</span>
                                    <span class="font-bold inline-flex items-center gap-1"><svg class="w-4 h-4 shrink-0 text-[#8C7869]" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 12h16v2a4 4 0 01-4 4H8a4 4 0 01-4-4v-2zm2 0V6a2 2 0 012-2h1.5M6 18l-1 2m13-2l1 2" /></svg> {{ $property->bathrooms ?? '—' }}</span>
                                </div>
                                <div>
                                    <span class="block text-[#8C7869] text-[10px]">{{ app()->getLocale() === 'ar' ? 'المساحة' : 'Area' }}</span>
                                    <span class="font-bold inline-flex items-center gap-1"><svg class="w-4 h-4 text-[#8C7869]" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 9V4.5M9 4.5H4.5M9 4.5L3.75 9.75M15 9V4.5M15 4.5h4.5M15 4.5l5.25 5.25M9 15v4.5M9 19.5H4.5M9 19.5l-5.25-5.25M15 15v4.5M15 19.5h4.5M15 19.5l5.25-5.25" /></svg> {{ $property->area_sqft ? number_format($property->area_sqft).' '.(app()->getLocale() === 'ar' ? 'م²' : 'm²') : '—' }}</span>
                                </div>
                            </div>

                            <a href="{{ route('property.detail', $property->id) }}"
                               class="w-full block text-center py-3 bg-[#26201D] hover:bg-[#3A302B] dark:bg-[#8C7869] dark:hover:bg-[#7A6759] text-white rounded-xl font-bold text-xs shadow-sm hover:shadow transition-all">
                                {{ app()->getLocale() === 'ar' ? 'تفاصيل العقار والتواصل' : 'View Details & Contact' }}
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-16 bg-[#F2ECE4]/50 dark:bg-[#1E1916] rounded-3xl border border-dashed border-[#D9D2C9] dark:border-[#332A26]">
                    <p class="text-[#6B5D54] dark:text-[#B5A599] text-sm font-medium">{{ app()->getLocale() === 'ar' ? 'لا توجد عقارات مميزة حالياً.' : 'No featured properties available.' }}</p>
                </div>
            @endforelse
        </div>
    </section>


    @php($isAr = app()->getLocale() === 'ar')

    {{-- Browse entry points: by property type and by city, with live counts. --}}
    @if($browseTypes->isNotEmpty() || $browseAreas->isNotEmpty())
    <section class="mb-16 grid grid-cols-1 lg:grid-cols-5 gap-6" aria-labelledby="browse-heading">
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

    <!-- Interactive Property Map Section -->
    <section class="mb-16">
        <div class="text-center max-w-2xl mx-auto mb-8">
            <span class="text-xs font-bold uppercase tracking-widest text-[#8C7869] block mb-1.5">{{ $isAr ? 'استكشاف جغرافي' : 'GEOGRAPHIC EXPLORER' }}</span>
            <h2 class="text-2xl sm:text-3xl font-black text-[#26201D] dark:text-white mb-2">{{ __('Interactive Property Map') }}</h2>
            <p class="text-[#6B5D54] dark:text-[#B5A599] text-sm sm:text-base">{{ __('Explore listings geographically across cities and neighborhoods') }}</p>
        </div>
        <div class="rounded-3xl overflow-hidden shadow-lg border border-[#EBE6DF] dark:border-[#332A26]">
            <x-property-map :properties="$mapProperties" />
        </div>
    </section>

    {{-- Owners and seekers: the two public request flows. --}}
    <section class="mb-16 grid grid-cols-1 md:grid-cols-2 gap-6" aria-label="{{ $isAr ? 'خدمات للملاك والباحثين' : 'For owners and seekers' }}">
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
            <a href="{{ route('property.request') }}" class="self-start inline-flex items-center gap-2 rounded-full bg-[#26201D] hover:bg-[#3A302B] dark:bg-[#8C7869] dark:hover:bg-[#7A6759] text-white px-6 py-3 text-sm font-bold transition-colors">
                {{ $isAr ? 'اطلب عقاراً' : 'Request a property' }}
            </a>
        </div>
    </section>

    @if($latestNews->isNotEmpty())
    <section class="mb-16" aria-labelledby="news-heading">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-[#8C7869] block mb-1.5">{{ $isAr ? 'رؤى السوق' : 'MARKET INSIGHTS' }}</span>
                <h2 id="news-heading" class="text-2xl sm:text-3xl font-black text-[#26201D] dark:text-white mb-2">{{ $isAr ? 'أحدث الأخبار والأدلة العقارية' : 'Latest news and guides' }}</h2>
                <p class="text-[#6B5D54] dark:text-[#B5A599] text-sm sm:text-base">{{ $isAr ? 'نصائح السوق والتملك والإيجار' : 'Market insight, buying and renting advice' }}</p>
            </div>
            <a href="{{ route('news') }}" class="inline-flex items-center gap-2 text-sm font-bold text-[#26201D] dark:text-[#E5DCD0] hover:text-[#8C7869] dark:hover:text-amber-300 transition-colors">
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

    <!-- Why Choose Us Features Grid -->
    <section class="mb-12 py-12 bg-[#F2ECE4]/70 dark:bg-[#1E1916] rounded-3xl p-8 lg:p-12 border border-[#EBE6DF] dark:border-[#332A26]">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <h2 class="text-2xl sm:text-3xl font-black text-[#26201D] dark:text-white mb-3">{{ __('Why Choose :brand?', ['brand' => $brand->name()]) }}</h2>
            <p class="text-[#6B5D54] dark:text-[#B5A599] text-sm sm:text-base">{{ __('We provide comprehensive real estate management and marketing solutions') }}</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white dark:bg-[#26201D] p-6 rounded-2xl shadow-xs border border-[#EBE6DF] dark:border-[#332A26]">
                <div class="w-12 h-12 rounded-xl bg-[#F2ECE4] dark:bg-[#332A26] text-[#8C7869] dark:text-amber-300 flex items-center justify-center text-2xl mb-4">
                    <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 3v1.5M4.5 8.25H3m18 0h-1.5M4.5 12H3m18 0h-1.5m-15 3.75H3m18 0h-1.5M8.25 19.5V21M12 3v1.5m0 15V21m3.75-18v1.5m0 15V21m-9-1.5h10.5a2.25 2.25 0 002.25-2.25V6.75a2.25 2.25 0 00-2.25-2.25H6.75A2.25 2.25 0 004.5 6.75v10.5a2.25 2.25 0 002.25 2.25zm.75-12h9v9h-9v-9z" /></svg>
                </div>
                <h3 class="text-lg font-bold text-[#26201D] dark:text-white mb-2">{{ __('Smart Solutions') }}</h3>
                <p class="text-sm text-[#6B5D54] dark:text-[#B5A599] leading-relaxed">{{ __('Interactive virtual tours, 3D property models and expert valuations.') }}</p>
            </div>

            <div class="bg-white dark:bg-[#26201D] p-6 rounded-2xl shadow-xs border border-[#EBE6DF] dark:border-[#332A26]">
                <div class="w-12 h-12 rounded-xl bg-[#F2ECE4] dark:bg-[#332A26] text-[#8C7869] dark:text-amber-300 flex items-center justify-center text-2xl mb-4">
                    <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" /></svg>
                </div>
                <h3 class="text-lg font-bold text-[#26201D] dark:text-white mb-2">{{ __('Verified Listings') }}</h3>
                <p class="text-sm text-[#6B5D54] dark:text-[#B5A599] leading-relaxed">{{ __('Every listing is reviewed and validated for maximum security and peace of mind.') }}</p>
            </div>

            <div class="bg-white dark:bg-[#26201D] p-6 rounded-2xl shadow-xs border border-[#EBE6DF] dark:border-[#332A26]">
                <div class="w-12 h-12 rounded-xl bg-[#F2ECE4] dark:bg-[#332A26] text-[#8C7869] dark:text-amber-300 flex items-center justify-center text-2xl mb-4">
                    <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" /></svg>
                </div>
                <h3 class="text-lg font-bold text-[#26201D] dark:text-white mb-2">{{ __('Seamless Experience') }}</h3>
                <p class="text-sm text-[#6B5D54] dark:text-[#B5A599] leading-relaxed">{{ __('Effortless search, direct agent communication and automated bookings.') }}</p>
            </div>
        </div>
    </section>
</div>
@endsection
