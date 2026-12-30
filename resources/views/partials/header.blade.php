<!-- Top announcement bar -->
<div data-top-nav class="bg-ns-cyan text-secondary relative z-[60] px-4 py-2 text-xs sm:text-[13px]">
    <div class="main-container flex items-center justify-center gap-3 pr-6 text-center">
        <span class="hidden sm:inline-flex items-center rounded-full bg-white/75 px-2.5 py-0.5 text-[11px] font-semibold uppercase tracking-wide text-[#142e6e]">
            MVP + Showcase
        </span>
        <p class="font-medium leading-tight">
            Nexvearo GPU Resource &amp; Workload Orchestration Platform —
            <a href="{{ route('nvidia.showcase') }}" class="underline decoration-[#142e6e]/60 underline-offset-2 hover:text-[#142e6e] font-semibold">
                Explore the Proposed NVIDIA Technical Showcase →
            </a>
        </p>
        <button type="button" data-top-nav-close aria-label="Dismiss announcement" class="absolute right-3 top-1/2 -translate-y-1/2 rounded-full p-1 text-secondary/70 hover:bg-white/50 hover:text-secondary transition-colors cursor-pointer">
            <svg class="size-3.5" viewBox="0 0 20 20" fill="none">
                <path d="M5 5l10 10M15 5L5 15" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            </svg>
        </button>
    </div>
</div>

<!-- Floating Pill Header -->
<header>
    <div
        data-header-shell
        style="top: 52px;"
        class="nex-header-shell fixed left-1/2 z-50 flex w-[calc(100%-24px)] max-w-[1290px] -translate-x-1/2 items-center justify-between rounded-[20px] border border-white/80 bg-white/95 px-3 py-2 backdrop-blur-xl sm:w-[calc(100%-40px)] sm:px-4"
    >
        <!-- Brand -->
        <a href="{{ route('home') }}" class="shrink-0 pl-1" aria-label="Nexvearo Home">
            <x-brand-logo variant="dark" />
        </a>

        <!-- Desktop Navigation -->
        <nav class="hidden items-center gap-1 xl:flex" aria-label="Primary navigation">
            <!-- Platform Mega Menu -->
            <div class="nav-item relative" data-menu="platform">
                <button
                    type="button"
                    data-menu-trigger
                    aria-expanded="false"
                    class="flex items-center gap-1.5 rounded-xl px-3.5 py-2.5 text-[15px] font-medium text-secondary/75 hover:bg-background-3 hover:text-secondary transition-colors cursor-pointer"
                >
                    <span>Platform</span>
                    <svg class="nav-arrow size-4 transition-transform duration-200" viewBox="0 0 20 20" fill="none">
                        <path d="M5.5 7.5 10 12l4.5-4.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
                <div class="nav-dropdown absolute left-1/2 top-full pt-3 w-[680px]">
                    <div class="rounded-[22px] border border-stroke-1 bg-white p-4 shadow-[0_24px_60px_-20px_rgba(20,46,110,0.22)]">
                        <div class="grid grid-cols-12 gap-4">
                            <div class="col-span-7 space-y-1">
                                <p class="px-3 pb-1.5 text-[11px] font-semibold uppercase tracking-wider text-secondary/45">Core Modules (BA 3.1 – 3.5)</p>
                                @foreach (config('nexvearo.modules') as $mod)
                                    <a href="{{ route('platform') }}#module-{{ $mod['id'] }}" class="group flex items-start gap-3 rounded-xl px-3 py-2.5 hover:bg-background-3 transition-colors">
                                        <span class="mt-0.5 flex size-8 shrink-0 items-center justify-center rounded-lg bg-[#edf2ff] text-[#142e6e] group-hover:bg-[#142e6e] group-hover:text-white transition-colors">
                                            <svg class="size-4" viewBox="0 0 20 20" fill="none">
                                                <rect x="3" y="3" width="6" height="6" rx="1.5" stroke="currentColor" stroke-width="1.5"/>
                                                <rect x="11" y="3" width="6" height="6" rx="1.5" stroke="currentColor" stroke-width="1.5"/>
                                                <rect x="3" y="11" width="6" height="6" rx="1.5" stroke="currentColor" stroke-width="1.5"/>
                                                <rect x="11" y="11" width="6" height="6" rx="1.5" stroke="currentColor" stroke-width="1.5"/>
                                            </svg>
                                        </span>
                                        <span>
                                            <span class="block text-sm font-semibold text-secondary">{{ $mod['tab'] }}</span>
                                            <span class="block text-xs text-secondary/55 line-clamp-1">{{ $mod['heading'] }}</span>
                                        </span>
                                    </a>
                                @endforeach
                            </div>
                            <div class="col-span-5 flex flex-col justify-between rounded-2xl bg-gradient-to-b from-[#142e6e] to-[#20459c] p-5 text-white">
                                <div>
                                    <span class="inline-flex rounded-full bg-white/15 px-2.5 py-1 text-[10px] font-semibold uppercase tracking-wider text-[#83e7ee]">PHP / Laravel + SQL</span>
                                    <p class="mt-3 text-base font-semibold leading-snug">Structured visibility before automation.</p>
                                    <p class="mt-2 text-xs leading-relaxed text-white/75">Explore exact MVP capabilities, normalized SQL tables, and role-based governance.</p>
                                </div>
                                <a href="{{ route('platform') }}" class="mt-5 inline-flex items-center gap-1.5 text-xs font-semibold text-[#c6f56f] hover:underline">
                                    View full platform overview →
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- NVIDIA Stack Mega Menu -->
            <div class="nav-item relative" data-menu="nvidia">
                <button
                    type="button"
                    data-menu-trigger
                    aria-expanded="false"
                    class="flex items-center gap-1.5 rounded-xl px-3.5 py-2.5 text-[15px] font-medium text-secondary/75 hover:bg-background-3 hover:text-secondary transition-colors cursor-pointer"
                >
                    <span>NVIDIA Stack</span>
                    <svg class="nav-arrow size-4 transition-transform duration-200" viewBox="0 0 20 20" fill="none">
                        <path d="M5.5 7.5 10 12l4.5-4.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
                <div class="nav-dropdown absolute left-1/2 top-full pt-3 w-[640px]">
                    <div class="rounded-[22px] border border-stroke-1 bg-white p-4 shadow-[0_24px_60px_-20px_rgba(20,46,110,0.22)]">
                        <div class="mb-3 flex items-center justify-between px-2">
                            <span class="text-[11px] font-semibold uppercase tracking-wider text-secondary/45">Proposed Technical Showcase</span>
                            <span class="rounded-full bg-[#e8fbc6] px-2.5 py-0.5 text-[10px] font-semibold text-[#2d4a00]">BA Section 5.1</span>
                        </div>
                        <div class="grid grid-cols-2 gap-1.5">
                            @foreach (config('nexvearo.nvidia_stack') as $tech)
                                <a href="{{ route('nvidia.showcase') }}#{{ $tech['key'] }}" class="group rounded-xl border border-transparent p-3 hover:border-stroke-1 hover:bg-background-2 transition-colors">
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm font-semibold text-secondary group-hover:text-[#142e6e]">{{ $tech['name'] }}</span>
                                        <span class="size-2 rounded-full bg-[#76b900]"></span>
                                    </div>
                                    <p class="mt-0.5 text-[11px] font-medium text-[#142e6e]/80">{{ $tech['layer'] }}</p>
                                    <p class="mt-1 text-xs text-secondary/55 line-clamp-1">{{ $tech['role'] }}</p>
                                </a>
                            @endforeach
                            <a href="{{ route('nvidia.showcase') }}" class="flex flex-col justify-center rounded-xl bg-[#edf2ff] p-3 text-[#142e6e] hover:bg-[#dce6ff] transition-colors">
                                <span class="text-xs font-semibold">Full Architecture Diagram</span>
                                <span class="mt-0.5 text-[11px] text-[#142e6e]/75">See how showcase layers align with Laravel &amp; SQL →</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <a href="{{ route('nex.x1') }}" class="inline-flex items-center gap-1.5 rounded-xl px-3.5 py-2.5 text-[15px] font-medium transition-colors {{ request()->routeIs('nex.x1') ? 'bg-[#edf2ff] text-[#142e6e]' : 'text-secondary/75 hover:bg-background-3 hover:text-secondary' }}">
                <span>Nex X.1</span>
                <span class="rounded-full bg-[#e8fbc6] px-2 py-0.5 text-[10px] font-semibold uppercase text-[#2a5400]">Demo</span>
            </a>
            <a href="{{ route('pricing') }}" class="rounded-xl px-3.5 py-2.5 text-[15px] font-medium transition-colors {{ request()->routeIs('pricing') ? 'bg-[#edf2ff] text-[#142e6e]' : 'text-secondary/75 hover:bg-background-3 hover:text-secondary' }}">Pricing</a>
            <a href="{{ route('about') }}" class="rounded-xl px-3.5 py-2.5 text-[15px] font-medium transition-colors {{ request()->routeIs('about') ? 'bg-[#edf2ff] text-[#142e6e]' : 'text-secondary/75 hover:bg-background-3 hover:text-secondary' }}">About</a>
            <a href="{{ route('contact') }}" class="rounded-xl px-3.5 py-2.5 text-[15px] font-medium transition-colors {{ request()->routeIs('contact') ? 'bg-[#edf2ff] text-[#142e6e]' : 'text-secondary/75 hover:bg-background-3 hover:text-secondary' }}">Contact</a>
        </nav>

        <!-- Desktop CTAs -->
        <div class="hidden items-center gap-2 xl:flex">
            <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="rounded-xl px-3.5 py-2.5 text-sm font-medium text-secondary/75 hover:bg-background-3 hover:text-secondary transition-colors">
                {{ auth()->check() ? 'Dashboard' : 'Console Login' }}
            </a>
            <x-btn-v3 :href="route('contact')" variant="secondary" size="sm">Request Demo</x-btn-v3>
        </div>

        <!-- Mobile Menu Toggle -->
        <button
            type="button"
            data-mobile-toggle
            aria-label="Open menu"
            aria-expanded="false"
            class="flex size-10 items-center justify-center rounded-xl bg-background-3 text-secondary hover:bg-background-4 xl:hidden cursor-pointer"
        >
            <svg class="size-5" viewBox="0 0 24 24" fill="none">
                <path d="M4 7h16M4 12h16M4 17h16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
            </svg>
        </button>
    </div>
</header>

<!-- Mobile Slide-Over Navigation Drawer -->
<div data-mobile-drawer class="fixed inset-0 z-[70] hidden xl:hidden" role="dialog" aria-modal="true" aria-label="Mobile navigation">
    <div data-mobile-close class="absolute inset-0 bg-[#0c1f4d]/45 backdrop-blur-xs"></div>
    <aside class="absolute right-0 top-0 flex h-full w-full max-w-[340px] flex-col bg-white shadow-2xl">
        <div class="flex items-center justify-between border-b border-stroke-1 px-5 py-4">
            <x-brand-logo variant="dark" size="sm" />
            <button type="button" data-mobile-close aria-label="Close menu" class="flex size-9 items-center justify-center rounded-xl bg-background-3 text-secondary cursor-pointer">
                <svg class="size-5" viewBox="0 0 20 20" fill="none">
                    <path d="M5 5l10 10M15 5L5 15" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                </svg>
            </button>
        </div>
        <div class="flex-1 overflow-y-auto px-5 py-5 space-y-6">
            <nav class="space-y-1">
                <a href="{{ route('home') }}" class="block rounded-xl px-3.5 py-2.5 text-base font-medium {{ request()->routeIs('home') ? 'bg-[#edf2ff] text-[#142e6e]' : 'text-secondary hover:bg-background-3' }}">Home</a>
                <a href="{{ route('platform') }}" class="block rounded-xl px-3.5 py-2.5 text-base font-medium {{ request()->routeIs('platform') ? 'bg-[#edf2ff] text-[#142e6e]' : 'text-secondary hover:bg-background-3' }}">Platform Overview</a>
                <a href="{{ route('nvidia.showcase') }}" class="block rounded-xl px-3.5 py-2.5 text-base font-medium {{ request()->routeIs('nvidia.showcase') ? 'bg-[#edf2ff] text-[#142e6e]' : 'text-secondary hover:bg-background-3' }}">NVIDIA Technical Showcase</a>
                <a href="{{ route('nex.x1') }}" class="block rounded-xl px-3.5 py-2.5 text-base font-medium {{ request()->routeIs('nex.x1') ? 'bg-[#edf2ff] text-[#142e6e]' : 'text-secondary hover:bg-background-3' }}">Nex X.1 Demo</a>
                <a href="{{ route('pricing') }}" class="block rounded-xl px-3.5 py-2.5 text-base font-medium {{ request()->routeIs('pricing') ? 'bg-[#edf2ff] text-[#142e6e]' : 'text-secondary hover:bg-background-3' }}">Pricing Plans</a>
                <a href="{{ route('about') }}" class="block rounded-xl px-3.5 py-2.5 text-base font-medium {{ request()->routeIs('about') ? 'bg-[#edf2ff] text-[#142e6e]' : 'text-secondary hover:bg-background-3' }}">About Nexvearo</a>
                <a href="{{ route('contact') }}" class="block rounded-xl px-3.5 py-2.5 text-base font-medium {{ request()->routeIs('contact') ? 'bg-[#edf2ff] text-[#142e6e]' : 'text-secondary hover:bg-background-3' }}">Contact &amp; Offices</a>
                <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="block rounded-xl px-3.5 py-2.5 text-base font-medium text-[#142e6e] hover:bg-[#edf2ff]">{{ auth()->check() ? 'Open Dashboard' : 'Console Login (/login)' }}</a>
            </nav>

            <div class="rounded-2xl bg-background-3 p-4 space-y-3 text-xs text-secondary/75">
                <div>
                    <p class="font-semibold text-secondary">United States</p>
                    <p>353 Kearny Street, San Francisco, CA</p>
                    <a href="tel:+14155784931" class="font-medium text-[#142e6e]">+1 415-578-4931</a>
                </div>
                <div class="border-t border-stroke-1 pt-3">
                    <p class="font-semibold text-secondary">Sri Lanka</p>
                    <p>16 Station Road, Colombo 04</p>
                    <a href="tel:+94770025343" class="font-medium text-[#142e6e]">+94 77 002 5343</a>
                </div>
            </div>
        </div>
        <div class="border-t border-stroke-1 p-5">
            <x-btn-v3 :href="route('contact')" variant="secondary" class="w-full justify-center">Request Demo</x-btn-v3>
        </div>
    </aside>
</div>
