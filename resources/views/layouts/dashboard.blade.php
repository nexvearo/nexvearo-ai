<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — Nexvearo Console</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    @vite(['resources/css/dashboard.css', 'resources/js/dashboard.js'])
</head>
<body class="min-h-screen">
    <!-- Mobile Sidebar Backdrop -->
    <div data-sidebar-backdrop data-mobile-sidebar-close class="fixed inset-0 z-40 hidden bg-black/40 backdrop-blur-[1px] xl:hidden"></div>

    <!-- Fixed Vertical Vuexy Sidebar -->
    <aside data-sidebar class="vx-sidebar fixed inset-y-0 left-0 z-50 flex flex-col -translate-x-full xl:translate-x-0">
        <!-- Brand Logo -->
        <div class="flex h-[68px] shrink-0 items-center justify-between px-5">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 overflow-hidden">
                <span class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-[#7367f0] shadow-[0_3px_10px_rgba(115,103,240,0.4)]">
                    <svg class="size-4" viewBox="0 0 32 32" fill="none">
                        <rect x="5" y="5" width="8" height="8" rx="2.2" fill="#fff"/>
                        <rect x="19" y="5" width="8" height="8" rx="2.2" fill="#c7d2fe"/>
                        <rect x="5" y="19" width="8" height="8" rx="2.2" fill="#c7d2fe"/>
                        <rect x="19" y="19" width="8" height="8" rx="2.2" fill="#83e7ee"/>
                        <path d="M13 9H19M9 13V19M23 13V19M13 23H19" stroke="#fff" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </span>
                <span class="vx-hide-collapsed text-[1.22rem] font-bold tracking-tight text-[var(--vx-heading)] whitespace-nowrap">Nexvearo</span>
            </a>

            <button type="button" data-sidebar-collapse aria-label="Collapse sidebar" class="hidden xl:flex size-6 items-center justify-center rounded-full border border-[var(--vx-border)] text-[var(--vx-muted)] hover:text-[#7367f0] cursor-pointer">
                <svg class="size-3.5" viewBox="0 0 20 20" fill="none">
                    <circle cx="10" cy="10" r="6" stroke="currentColor" stroke-width="1.6"/>
                    <circle cx="10" cy="10" r="2" fill="currentColor"/>
                </svg>
            </button>
            <button type="button" data-mobile-sidebar-close aria-label="Close menu" class="xl:hidden text-[var(--vx-muted)] hover:text-[var(--vx-heading)] cursor-pointer">
                <svg class="size-5" viewBox="0 0 20 20" fill="none">
                    <path d="M5 5l10 10M15 5L5 15" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                </svg>
            </button>
        </div>

        <!-- Navigation Menu -->
        <nav class="flex-1 overflow-y-auto py-2 space-y-0.5" aria-label="Sidebar navigation">
            <a href="{{ route('dashboard') }}" class="vx-menu-link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}">
                <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none">
                    <path d="M4 10.5 12 4l8 6.5V20a1 1 0 0 1-1 1h-5v-6H10v6H5a1 1 0 0 1-1-1v-9.5Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                </svg>
                <span class="vx-hide-collapsed">Dashboard</span>
            </a>

            <div class="vx-menu-header vx-hide-collapsed">Compute Infrastructure</div>

            <a href="{{ route('dashboard.gpu-nodes.index') }}" class="vx-menu-link {{ request()->routeIs('dashboard.gpu-nodes.*') ? 'is-active' : '' }}">
                <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none">
                    <rect x="3" y="4" width="18" height="7" rx="1.8" stroke="currentColor" stroke-width="1.7"/>
                    <rect x="3" y="13" width="18" height="7" rx="1.8" stroke="currentColor" stroke-width="1.7"/>
                    <circle cx="7" cy="7.5" r="1" fill="currentColor"/>
                    <circle cx="7" cy="16.5" r="1" fill="currentColor"/>
                </svg>
                <span class="vx-hide-collapsed">GPU Nodes</span>
            </a>

            <a href="{{ route('dashboard.compute-pools.index') }}" class="vx-menu-link {{ request()->routeIs('dashboard.compute-pools.*') ? 'is-active' : '' }}">
                <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none">
                    <rect x="3" y="3" width="8" height="8" rx="1.8" stroke="currentColor" stroke-width="1.7"/>
                    <rect x="13" y="3" width="8" height="8" rx="1.8" stroke="currentColor" stroke-width="1.7"/>
                    <rect x="3" y="13" width="8" height="8" rx="1.8" stroke="currentColor" stroke-width="1.7"/>
                    <rect x="13" y="13" width="8" height="8" rx="1.8" stroke="currentColor" stroke-width="1.7"/>
                </svg>
                <span class="vx-hide-collapsed">Compute Pools</span>
            </a>

            <div class="vx-menu-header vx-hide-collapsed">Operations</div>

            <a href="{{ route('dashboard.workloads.index') }}" class="vx-menu-link {{ request()->routeIs('dashboard.workloads.*') ? 'is-active' : '' }}">
                <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none">
                    <path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2" stroke="currentColor" stroke-width="1.7"/>
                    <rect x="9" y="3" width="6" height="4" rx="1" stroke="currentColor" stroke-width="1.7"/>
                    <path d="M9 12h6M9 16h4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                </svg>
                <span class="vx-hide-collapsed flex-1">Workloads</span>
                @if (($sidebarPendingWorkloads ?? 0) > 0)
                    <span class="vx-hide-collapsed rounded-full px-2 py-0.5 text-[11px] font-semibold {{ request()->routeIs('dashboard.workloads.*') ? 'bg-white/25 text-white' : 'bg-[#ff4c51] text-white' }}">
                        {{ $sidebarPendingWorkloads }}
                    </span>
                @endif
            </a>

            <a href="{{ route('dashboard.allocations.index') }}" class="vx-menu-link {{ request()->routeIs('dashboard.allocations.*') ? 'is-active' : '' }}">
                <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none">
                    <path d="M12 3v6m0 6v6M3 12h6m6 0h6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                    <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.7"/>
                </svg>
                <span class="vx-hide-collapsed">Allocations</span>
            </a>

            <a href="{{ route('dashboard.reports.index') }}" class="vx-menu-link {{ request()->routeIs('dashboard.reports.*') ? 'is-active' : '' }}">
                <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none">
                    <path d="M4 19h16M7 15v-4m5 4V7m5 8v-6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                </svg>
                <span class="vx-hide-collapsed">Reports</span>
            </a>

            <div class="vx-menu-header vx-hide-collapsed">Administration</div>

            @if (auth()->user()->canManageResources())
                <a href="{{ route('dashboard.inquiries.index') }}" class="vx-menu-link {{ request()->routeIs('dashboard.inquiries.*') ? 'is-active' : '' }}">
                    <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none">
                        <rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="1.7"/>
                        <path d="m4 7 8 6 8-6" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                    </svg>
                    <span class="vx-hide-collapsed flex-1">Inquiries</span>
                    @if (($sidebarNewInquiries ?? 0) > 0)
                        <span class="vx-hide-collapsed rounded-full px-2 py-0.5 text-[11px] font-semibold {{ request()->routeIs('dashboard.inquiries.*') ? 'bg-white/25 text-white' : 'bg-[#7367f0] text-white' }}">
                            {{ $sidebarNewInquiries }}
                        </span>
                    @endif
                </a>

                <a href="{{ route('dashboard.users.index') }}" class="vx-menu-link {{ request()->routeIs('dashboard.users.*') ? 'is-active' : '' }}">
                    <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none">
                        <circle cx="9" cy="8" r="3.5" stroke="currentColor" stroke-width="1.7"/>
                        <path d="M3 19c0-3 2.7-5 6-5s6 2 6 5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                        <circle cx="17" cy="9" r="2.5" stroke="currentColor" stroke-width="1.5"/>
                        <path d="M17.5 14.2c2.2.4 3.5 2 3.5 4.3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                    <span class="vx-hide-collapsed">Users &amp; RBAC</span>
                </a>
            @endif

            <a href="{{ route('dashboard.activity-logs.index') }}" class="vx-menu-link {{ request()->routeIs('dashboard.activity-logs.*') ? 'is-active' : '' }}">
                <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none">
                    <circle cx="12" cy="12" r="8.5" stroke="currentColor" stroke-width="1.7"/>
                    <path d="M12 7.5V12l3 2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                </svg>
                <span class="vx-hide-collapsed">Activity Logs</span>
            </a>

            <div class="pt-3 mt-3 border-t border-[var(--vx-border)]">
                <a href="{{ route('home') }}" class="vx-menu-link" target="_blank" rel="noopener noreferrer">
                    <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none">
                        <path d="M14 5h5v5M10 14 19 5M19 14v4a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1h4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span class="vx-hide-collapsed">Public Website</span>
                </a>
            </div>
        </nav>

        <!-- Sidebar Bottom DB Indicator -->
        <div class="vx-hide-collapsed m-3 rounded-lg bg-[var(--vx-hover-bg)] p-3 text-xs">
            <div class="flex items-center justify-between">
                <span class="font-semibold text-[var(--vx-heading)]">Database</span>
                <span class="inline-flex size-2 rounded-full bg-[#28c76f]"></span>
            </div>
            <p class="mt-0.5 font-mono text-[11px] text-[var(--vx-muted)]">{{ config('database.connections.' . config('database.default') . '.database', 'altitude1_nexvearo') }}</p>
        </div>
    </aside>

    <!-- Main Layout Area -->
    <div class="vx-main min-h-screen flex flex-col">
        <!-- Detached Floating Vuexy Navbar -->
        <header class="sticky top-0 z-30 px-4 sm:px-6 pt-4">
            <div class="vx-navbar mx-auto flex h-[60px] max-w-[1440px] items-center justify-between rounded-[0.45rem] px-4 sm:px-5">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button" data-mobile-sidebar-open aria-label="Open sidebar" class="xl:hidden rounded-md p-1.5 text-[var(--vx-heading)] hover:bg-[var(--vx-hover-bg)] cursor-pointer">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none">
                            <path d="M4 7h16M4 12h16M4 17h16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                        </svg>
                    </button>

                    <form action="{{ route('dashboard.workloads.index') }}" method="GET" class="hidden sm:flex items-center gap-2 text-sm">
                        <svg class="size-4 text-[var(--vx-muted)]" viewBox="0 0 24 24" fill="none">
                            <circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="1.8"/>
                            <path d="m20 20-3.5-3.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                        </svg>
                        <input
                            type="search"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Search workloads, projects..."
                            class="bg-transparent text-sm text-[var(--vx-heading)] placeholder:text-[var(--vx-muted)] focus:outline-none w-52 md:w-72"
                        >
                    </form>
                </div>

                <div class="flex items-center gap-2 sm:gap-3">
                    <span class="hidden md:inline-flex vx-badge vx-badge-primary">{{ auth()->user()->roleLabel() }}</span>

                    <!-- Light / Dark Theme Toggle -->
                    <button type="button" data-theme-toggle aria-label="Toggle theme" class="flex size-9 items-center justify-center rounded-full text-[var(--vx-heading)] hover:bg-[var(--vx-hover-bg)] cursor-pointer">
                        <svg class="size-[19px]" viewBox="0 0 24 24" fill="none">
                            <path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                        </svg>
                    </button>

                    <!-- User Dropdown -->
                    <div class="relative">
                        <button type="button" data-dropdown-trigger="user-menu" class="flex items-center gap-2.5 rounded-full p-0.5 hover:bg-[var(--vx-hover-bg)] cursor-pointer">
                            <span class="relative flex size-9 items-center justify-center rounded-full bg-[#7367f0] text-xs font-semibold text-white">
                                {{ auth()->user()->initials() }}
                                <span class="absolute bottom-0 right-0 size-2.5 rounded-full bg-[#28c76f] ring-2 ring-[var(--vx-card-bg)]"></span>
                            </span>
                        </button>

                        <div data-dropdown-panel="user-menu" class="vx-dropdown-menu hidden absolute right-0 top-full mt-2 w-60 p-2 z-50">
                            <div class="flex items-center gap-3 border-b border-[var(--vx-border)] px-3 py-2.5 mb-1">
                                <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-[#e9e7fd] text-xs font-semibold text-[#7367f0]">
                                    {{ auth()->user()->initials() }}
                                </span>
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-[var(--vx-heading)]">{{ auth()->user()->name }}</p>
                                    <p class="truncate text-xs text-[var(--vx-muted)]">{{ auth()->user()->roleLabel() }}</p>
                                </div>
                            </div>
                            <a href="{{ route('dashboard.workloads.create') }}" class="block rounded-md px-3 py-2 text-sm text-[var(--vx-heading)] hover:bg-[var(--vx-hover-bg)]">Submit Workload Request</a>
                            <a href="{{ route('dashboard.reports.index') }}" class="block rounded-md px-3 py-2 text-sm text-[var(--vx-heading)] hover:bg-[var(--vx-hover-bg)]">Utilization Reports</a>
                            <a href="{{ route('home') }}" class="block rounded-md px-3 py-2 text-sm text-[var(--vx-heading)] hover:bg-[var(--vx-hover-bg)]">View Landing Site</a>
                            <div class="my-1 border-t border-[var(--vx-border)]"></div>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full rounded-md px-3 py-2 text-left text-sm font-medium text-[#ff4c51] hover:bg-[#ffe2e3]/60 cursor-pointer">
                                    Sign Out
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Page Content -->
        <main class="mx-auto w-full max-w-[1440px] flex-1 px-4 sm:px-6 py-6 space-y-6">
            @if (session('status'))
                <div role="alert" class="flex items-center justify-between rounded-lg border border-[#28c76f]/30 bg-[var(--vx-success-bg)] px-4 py-3 text-sm font-medium text-[var(--vx-success-fg)]">
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div role="alert" class="flex items-center justify-between rounded-lg border border-[#ff4c51]/30 bg-[var(--vx-danger-bg)] px-4 py-3 text-sm font-medium text-[var(--vx-danger-fg)]">
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div role="alert" class="rounded-lg border border-[#ff4c51]/30 bg-[var(--vx-danger-bg)] px-4 py-3 text-sm text-[var(--vx-danger-fg)]">
                    <p class="font-semibold mb-1">Please review the following errors:</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="mx-auto flex w-full max-w-[1440px] flex-wrap items-center justify-between gap-2 px-4 sm:px-6 py-4 text-xs text-[var(--vx-muted)]">
            <p>© {{ date('Y') }} Nexvearo — GPU Workload Orchestration Console (PHP/Laravel &amp; SQL)</p>
            <p>
                <a href="{{ route('platform') }}" class="text-[#7367f0] hover:underline">Platform Scope</a> ·
                <a href="{{ route('nvidia.showcase') }}" class="text-[#7367f0] hover:underline">NVIDIA Showcase</a>
            </p>
        </footer>
    </div>
</body>
</html>
