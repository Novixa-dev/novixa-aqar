@props([
    'user' => null,
    'role' => null,
    'dashboardUrl' => null,
])
@if (auth()->check())
    @php
        $user = auth()->user();
        $role = $user->getRoleNames()->first() ?? 'user';
        $dashboardUrl = match($role) {
            'super_admin', 'admin' => '/admin',
            'staff', 'agent' => '/staff',
            'buyer' => '/buyer',
            'tenant' => '/tenant',
            'landlord' => '/landlord',
            'seller' => '/seller',
            'contractor' => '/contractor',
            default => '/admin',
        };
    @endphp
@endif
<header class="sticky top-0 z-40 w-full bg-[#FAF8F5]/90 dark:bg-[#141211]/90 backdrop-blur-xl border-b border-[#EBE6DF] dark:border-[#2C2522] transition-all duration-300">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="flex items-center justify-between h-16 sm:h-[76px]">
            <!-- Brand Logo & Identity -->
            <a href="/" class="flex items-center gap-2.5 sm:gap-3 group min-w-0">
                <img src="{{ asset('images/logo.svg') }}" class="h-9 sm:h-10 w-auto shrink-0 rounded-xl shadow-xs transition-transform duration-300 group-hover:scale-105" alt="" />
                <div class="flex flex-col min-w-0">
                    <span class="text-base sm:text-xl font-extrabold tracking-tight text-[#26201D] dark:text-white whitespace-nowrap truncate">
                        {{ $brand->name() }}
                    </span>
                    <span class="hidden sm:block text-[11px] font-medium text-[#8C7869] dark:text-[#C8B8A8] whitespace-nowrap truncate">
                        {{ $brand->tagline() }}
                    </span>
                </div>
            </a>

            <!-- Desktop Navigation Menu -->
            <nav class="hidden lg:flex items-center gap-8 font-medium text-sm text-[#4A403A] dark:text-[#D5C9BF]">
                {!! app(App\Services\MenuService::class)->buildMenu() !!}
            </nav>

            <!-- Actions: Theme Toggle + Language Switcher + Auth -->
            <div class="flex items-center gap-2.5 sm:gap-3">
                <!-- Theme Toggle Button (Light/Dark) -->
                <button type="button"
                        onclick="window.toggleTheme()"
                        class="p-2 rounded-full text-[#6B5D54] hover:text-[#26201D] dark:text-[#B5A599] dark:hover:text-white bg-[#F2ECE4] dark:bg-[#231D1A] hover:bg-[#E5DCD0] dark:hover:bg-[#332A26] border border-[#E5DCD0] dark:border-[#332A26] transition-all focus:outline-none cursor-pointer"
                        title="{{ app()->getLocale() === 'ar' ? 'تبديل المظهر (فاتح / داكن)' : 'Toggle Theme (Light / Dark)' }}"
                        aria-label="{{ app()->getLocale() === 'ar' ? 'تبديل المظهر' : 'Toggle Theme' }}">
                    <svg class="w-4 h-4 hidden dark:block text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <svg class="w-4 h-4 block dark:hidden text-[#26201D]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                    </svg>
                </button>

                <!-- Language Switcher Toggle Pill -->
                <div class="flex items-center bg-[#F2ECE4] dark:bg-[#231D1A] p-1 rounded-full border border-[#E5DCD0] dark:border-[#332A26]">
                    @if(app()->getLocale() === 'ar')
                        <a href="{{ route('lang.switch', 'en') }}"
                           class="flex items-center gap-1.5 px-3 py-1 text-xs font-bold text-[#26201D] dark:text-[#EBE6DF] hover:text-[#8C7869] dark:hover:text-amber-300 transition-colors"
                           title="التبديل إلى الإنجليزية">
                            <span aria-hidden="true">🇬🇧</span>
                            <span lang="en">English</span>
                        </a>
                    @else
                        <a href="{{ route('lang.switch', 'ar') }}"
                           class="flex items-center gap-1.5 px-3 py-1 text-xs font-bold text-[#26201D] dark:text-[#EBE6DF] hover:text-[#8C7869] dark:hover:text-amber-300 transition-colors"
                           title="التحويل إلى العربية">
                            <span aria-hidden="true">🇾🇪</span>
                            <span>العربية</span>
                        </a>
                    @endif
                </div>

                <!-- Auth Buttons / User Dropdown -->
                @if (auth()->check())
                    <div class="relative dropdown" x-data="{ open: false }" @click.outside="open = false" @keydown.escape.window="open = false">
                        <button type="button"
                                id="userDropdownBtn"
                                @click="open = !open"
                                onclick="const m = document.getElementById('userDropdownMenu'); if (m) { m.classList.toggle('hidden'); }"
                                :aria-expanded="open ? 'true' : 'false'"
                                aria-haspopup="true"
                                aria-controls="userDropdownMenu"
                                class="inline-flex items-center gap-2 px-3 py-1.5 text-sm font-semibold text-[#26201D] dark:text-[#EBE6DF] bg-[#F2ECE4] dark:bg-[#231D1A] hover:bg-[#E5DCD0] dark:hover:bg-[#332A26] rounded-full border border-[#E5DCD0] dark:border-[#332A26] transition-colors focus:outline-none focus:ring-2 focus:ring-[#8C7869] cursor-pointer">
                            <div class="w-7 h-7 rounded-full bg-[#26201D] dark:bg-[#8C7869] text-white flex items-center justify-center font-bold text-xs">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <span class="hidden md:inline max-w-[120px] truncate">{{ $user->name }}</span>
                            <svg class="w-4 h-4 text-[#8C7869] transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <!-- Dropdown Menu -->
                        <div id="userDropdownMenu"
                             x-show="open"
                             x-cloak
                             x-transition:enter="transition ease-out duration-150"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-100"
                             x-transition:leave-start="opacity-100 scale-100"
                             x-transition:leave-end="opacity-0 scale-95"
                             class="hidden absolute end-0 mt-2 w-56 bg-white dark:bg-[#1E1916] rounded-2xl shadow-2xl border border-[#EBE6DF] dark:border-[#332A26] py-2 z-50 dropdown-menu">
                            <div class="px-4 py-2.5 border-b border-[#EBE6DF] dark:border-[#332A26]">
                                <p class="text-xs font-medium text-[#8C7869]">{{ app()->getLocale() === 'ar' ? 'تم تسجيل الدخول كـ' : 'Signed in as' }}</p>
                                <p class="text-xs font-bold text-[#26201D] dark:text-white truncate">{{ $user->email }}</p>
                            </div>
                            <a href="{{ $dashboardUrl }}" class="flex items-center gap-2.5 px-4 py-2.5 text-xs font-semibold text-[#4A403A] dark:text-[#EBE6DF] hover:bg-[#FAF8F5] dark:hover:bg-[#2C2522] hover:text-[#26201D] dark:hover:text-white transition-colors">
                                <svg class="w-4 h-4 text-[#8C7869]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                                <span>{{ app()->getLocale() === 'ar' ? 'لوحة التحكم' : 'Dashboard' }}</span>
                            </a>
                            <a href="{{ route('wishlist') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-xs font-semibold text-[#4A403A] dark:text-[#EBE6DF] hover:bg-[#FAF8F5] dark:hover:bg-[#2C2522] hover:text-[#26201D] dark:hover:text-white transition-colors">
                                <svg class="w-4 h-4 text-[#8C7869]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12.01 6.001C6.5 1 1 8 5.782 13.001L12.011 20l6.23-7C23 8 17.5 1 12.01 6.002Z"/></svg>
                                <span>{{ app()->getLocale() === 'ar' ? 'المفضلة' : 'Wishlist' }}</span>
                            </a>
                            <a href="{{ route('saved-searches') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-xs font-semibold text-[#4A403A] dark:text-[#EBE6DF] hover:bg-[#FAF8F5] dark:hover:bg-[#2C2522] hover:text-[#26201D] dark:hover:text-white transition-colors">
                                <svg class="w-4 h-4 text-[#8C7869]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2a2 2 0 01-.6 1.4L4 17h5m6 0a3 3 0 11-6 0"/></svg>
                                <span>{{ app()->getLocale() === 'ar' ? 'عمليات البحث المحفوظة' : 'Saved searches' }}</span>
                            </a>
                            <a href="/user/profile" class="flex items-center gap-2.5 px-4 py-2.5 text-xs font-semibold text-[#4A403A] dark:text-[#EBE6DF] hover:bg-[#FAF8F5] dark:hover:bg-[#2C2522] hover:text-[#26201D] dark:hover:text-white transition-colors">
                                <svg class="w-4 h-4 text-[#8C7869]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                <span>{{ app()->getLocale() === 'ar' ? 'الملف الشخصي' : 'Profile' }}</span>
                            </a>
                            <div class="border-t border-[#EBE6DF] dark:border-[#332A26] my-1"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full flex items-center gap-2.5 px-4 py-2.5 text-xs font-semibold text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 text-start transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                    <span>{{ app()->getLocale() === 'ar' ? 'تسجيل الخروج' : 'Log out' }}</span>
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <div class="hidden sm:flex items-center gap-2">
                        <a href="{{ Route::has('login') ? route('login') : url('/login') }}"
                            class="px-4 py-2 text-sm font-semibold text-[#4A403A] hover:text-[#26201D] dark:text-[#D5C9BF] dark:hover:text-white rounded-full transition-colors">
                            {{ __('Log in') }}
                        </a>
                        <a href="{{ Route::has('register') ? route('register') : url('/register') }}"
                            class="px-5 py-2 text-sm font-bold text-white bg-[#26201D] hover:bg-[#3A302B] dark:bg-[#8C7869] dark:hover:bg-[#7A6759] rounded-full shadow-sm hover:shadow-md transition-all">
                            {{ __('Register') }}
                        </a>
                    </div>
                @endif

                <!-- Mobile Menu Button -->
                <button id="menuToggleButton" type="button"
                    class="inline-flex items-center justify-center p-2.5 text-[#4A403A] rounded-full lg:hidden hover:bg-[#F2ECE4] dark:text-[#D5C9BF] dark:hover:bg-[#231D1A] focus:outline-none transition-colors"
                    aria-label="{{ app()->getLocale() === 'ar' ? 'فتح القائمة' : 'Toggle navigation' }}"
                    aria-expanded="false"
                    aria-controls="menuToggle">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Drawer Menu -->
        <div class="hidden lg:hidden py-4 border-t border-[#EBE6DF] dark:border-[#2C2522]" id="menuToggle">
            <div class="flex flex-col gap-2">
                {!! app(App\Services\MenuService::class)->buildMenu() !!}
                @auth
                    <div class="flex flex-col gap-2 pt-4 mt-2 border-t border-[#EBE6DF] dark:border-[#2C2522]">
                        <a href="{{ $dashboardUrl }}" class="w-full text-center py-2.5 text-sm font-bold text-white bg-[#26201D] dark:bg-[#8C7869] rounded-xl">
                            {{ __('Dashboard') }}
                        </a>
                        <a href="{{ route('wishlist') }}" class="w-full text-center py-2.5 text-sm font-semibold text-[#26201D] dark:text-[#EBE6DF] bg-[#F2ECE4] dark:bg-[#231D1A] rounded-xl">
                            {{ __('Wishlist') }}
                        </a>
                        <a href="{{ route('saved-searches') }}" class="w-full text-center py-2.5 text-sm font-semibold text-[#26201D] dark:text-[#EBE6DF] bg-[#F2ECE4] dark:bg-[#231D1A] rounded-xl">
                            {{ app()->getLocale() === 'ar' ? 'عمليات البحث المحفوظة' : 'Saved searches' }}
                        </a>
                        <a href="/user/profile" class="w-full text-center py-2.5 text-sm font-semibold text-[#26201D] dark:text-[#EBE6DF] bg-[#F2ECE4] dark:bg-[#231D1A] rounded-xl">
                            {{ __('Profile') }}
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-center py-2.5 text-sm font-semibold text-red-600 bg-red-50 dark:bg-red-900/20 rounded-xl">
                                {{ __('Log out') }}
                            </button>
                        </form>
                    </div>
                @else
                    <div class="flex flex-col gap-2 pt-4 mt-2 border-t border-[#EBE6DF] dark:border-[#2C2522]">
                        <a href="{{ Route::has('login') ? route('login') : url('/login') }}"
                            class="w-full text-center py-2.5 text-sm font-semibold text-[#26201D] dark:text-[#EBE6DF] bg-[#F2ECE4] dark:bg-[#231D1A] rounded-xl">
                            {{ __('Log in') }}
                        </a>
                        <a href="{{ Route::has('register') ? route('register') : url('/register') }}"
                            class="w-full text-center py-2.5 text-sm font-bold text-white bg-[#26201D] dark:bg-[#8C7869] rounded-xl">
                            {{ __('Register') }}
                        </a>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</header>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const toggleBtn = document.getElementById('menuToggleButton');
        const mobileMenu = document.getElementById('menuToggle');
        if (toggleBtn && mobileMenu) {
            toggleBtn.addEventListener('click', function() {
                const isOpen = mobileMenu.classList.toggle('hidden') === false;
                toggleBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            });
        }
    });
</script>
