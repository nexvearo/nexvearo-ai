<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — Nexvearo Console</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    @vite(['resources/css/dashboard.css', 'resources/js/dashboard.js'])
</head>
<body class="min-h-screen bg-[var(--vx-card-bg)] text-[var(--vx-body)]">
    <div class="flex min-h-screen">
        <!-- Left 8-col Vuexy Auth Cover Panel -->
        <div class="relative hidden lg:flex lg:w-7/12 xl:w-8/12 flex-col justify-between overflow-hidden bg-[#f8f7fa] dark:bg-[#25293c] p-10">
            <!-- Brand Header -->
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 z-10">
                <span class="flex size-9 items-center justify-center rounded-lg bg-[#7367f0] shadow-[0_4px_12px_rgba(115,103,240,0.4)]">
                    <svg class="size-5" viewBox="0 0 32 32" fill="none">
                        <rect x="5" y="5" width="8" height="8" rx="2.2" fill="#ffffff"/>
                        <rect x="19" y="5" width="8" height="8" rx="2.2" fill="#c7d2fe"/>
                        <rect x="5" y="19" width="8" height="8" rx="2.2" fill="#c7d2fe"/>
                        <rect x="19" y="19" width="8" height="8" rx="2.2" fill="#83e7ee"/>
                        <path d="M13 9H19M9 13V19M23 13V19M13 23H19" stroke="#ffffff" stroke-width="1.8" stroke-linecap="round"/>
                    </svg>
                </span>
                <span class="text-xl font-bold tracking-tight text-[#444050]">Nexvearo</span>
                <span class="rounded bg-[#e9e7fd] px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-[#7367f0]">Console</span>
            </a>

            <!-- Center GPU Analytics Cover Illustration -->
            <div class="relative mx-auto my-auto w-full max-w-[600px] py-8">
                <div class="absolute -top-10 -left-10 size-52 rounded-full bg-[#7367f0]/15 blur-3xl"></div>
                <div class="absolute -bottom-10 -right-10 size-56 rounded-full bg-[#00bad1]/15 blur-3xl"></div>

                <div class="relative rounded-2xl bg-white p-7 shadow-[0_24px_60px_-20px_rgba(47,43,61,0.18)] border border-[#e6e6e8] space-y-6">
                    <div class="flex items-center justify-between border-b border-[#e6e6e8] pb-4">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-[#7367f0]">AI GPU Control Plane</p>
                            <h2 class="text-lg font-semibold text-[#444050] mt-0.5">{{ config('database.connections.' . config('database.default') . '.database', 'altitude1_nexvearo') }} Cluster Overview</h2>
                        </div>
                        <span class="vx-badge vx-badge-success">Live SQL</span>
                    </div>

                    <div class="grid grid-cols-3 gap-4">
                        <div class="rounded-xl bg-[#f8f7fa] p-4">
                            <p class="text-xs text-[#6d6b77]">Compute Pools</p>
                            <p class="text-2xl font-semibold text-[#444050] mt-1">4</p>
                            <span class="text-[11px] font-medium text-[#28c76f]">US &amp; Sri Lanka</span>
                        </div>
                        <div class="rounded-xl bg-[#e9e7fd]/70 p-4">
                            <p class="text-xs text-[#7367f0]">Registered GPUs</p>
                            <p class="text-2xl font-semibold text-[#7367f0] mt-1">56</p>
                            <span class="text-[11px] font-medium text-[#7367f0]">H100 / A100 / L40S</span>
                        </div>
                        <div class="rounded-xl bg-[#d6f4f8]/60 p-4">
                            <p class="text-xs text-[#00899c]">RBAC Roles</p>
                            <p class="text-2xl font-semibold text-[#444050] mt-1">3</p>
                            <span class="text-[11px] font-medium text-[#00bad1]">Audit Logged</span>
                        </div>
                    </div>

                    <div class="space-y-3">
                        @foreach ([
                            ['Training-Prod', '75%', 'w-3/4', 'bg-[#7367f0]'],
                            ['Inference-US', '38%', 'w-[38%]', 'bg-[#00bad1]'],
                            ['Research-SL', '33%', 'w-1/3', 'bg-[#28c76f]'],
                        ] as [$name, $pct, $w, $color])
                            <div>
                                <div class="flex justify-between text-xs mb-1.5">
                                    <span class="font-medium text-[#444050]">{{ $name }}</span>
                                    <span class="font-mono text-[#6d6b77]">{{ $pct }}</span>
                                </div>
                                <div class="h-2 w-full rounded-full bg-[#ebebed] overflow-hidden">
                                    <div class="h-full rounded-full {{ $color }} {{ $w }}"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-between text-xs text-[#808390] z-10">
                <span>Nexvearo Technologies, Inc. • Nexvearo Technologies (Private) Limited</span>
                <span class="font-mono">PHP / Laravel + MariaDB</span>
            </div>
        </div>

        <!-- Right 4-col Vuexy Login Form -->
        <div class="flex w-full lg:w-5/12 xl:w-4/12 items-center justify-center p-6 sm:p-10 bg-[var(--vx-card-bg)]">
            <div class="w-full max-w-[400px] space-y-6">
                <div class="lg:hidden flex items-center gap-2.5 mb-4">
                    <span class="flex size-9 items-center justify-center rounded-lg bg-[#7367f0]">
                        <svg class="size-5" viewBox="0 0 32 32" fill="none">
                            <rect x="5" y="5" width="8" height="8" rx="2.2" fill="#fff"/>
                            <rect x="19" y="5" width="8" height="8" rx="2.2" fill="#c7d2fe"/>
                            <rect x="5" y="19" width="8" height="8" rx="2.2" fill="#c7d2fe"/>
                            <rect x="19" y="19" width="8" height="8" rx="2.2" fill="#83e7ee"/>
                        </svg>
                    </span>
                    <span class="text-xl font-bold text-[#444050]">Nexvearo</span>
                </div>

                <div>
                    <h1 class="text-2xl font-semibold text-[#444050]">Welcome to Nexvearo!</h1>
                    <p class="mt-1.5 text-sm text-[#6d6b77]">Sign in to manage GPU nodes, compute pools, workloads, and allocations.</p>
                </div>

                @if (session('status'))
                    <div class="rounded-md bg-[#ddf6e8] px-4 py-3 text-sm font-medium text-[#1e7e49]">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="rounded-md bg-[#ffe2e3] px-4 py-3 text-sm font-medium text-[#b5272b]">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('login.attempt') }}" method="POST" class="space-y-5">
                    @csrf
                    <div>
                        <label for="email" class="vx-label">Email Address</label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            required
                            autofocus
                            value="{{ old('email') }}"
                            placeholder="admin@nexvearo.com"
                            class="vx-input"
                        >
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label for="password" class="vx-label !mb-0">Password</label>
                        </div>
                        <div class="relative">
                            <input
                                id="password"
                                name="password"
                                type="password"
                                required
                                placeholder="••••••••••••"
                                class="vx-input pr-10"
                            >
                            <button
                                type="button"
                                data-password-toggle="password"
                                aria-label="Toggle password visibility"
                                class="absolute right-2.5 top-1/2 -translate-y-1/2 text-[#808390] hover:text-[#7367f0] cursor-pointer"
                            >
                                <svg class="size-4" viewBox="0 0 24 24" fill="none">
                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z" stroke="currentColor" stroke-width="1.8"/>
                                    <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.8"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between text-sm">
                        <label class="inline-flex items-center gap-2 text-[#6d6b77] cursor-pointer">
                            <input type="checkbox" name="remember" class="rounded border-[#e6e6e8] text-[#7367f0] focus:ring-[#7367f0]">
                            <span>Remember Me</span>
                        </label>
                    </div>

                    <x-turnstile />

                    <button type="submit" class="vx-btn vx-btn-primary w-full py-2.5 text-[15px]">
                        Sign In to Dashboard
                    </button>
                </form>

                <!-- Quick Demo Role Pills -->
                <div class="rounded-lg border border-dashed border-[#c8c4f9] bg-[#f8f7fa] p-4 space-y-2.5">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-[#7367f0]">Demo Accounts (Click to Autofill)</p>
                    <div class="grid grid-cols-3 gap-2">
                        <button type="button" data-demo-email="admin@nexvearo.com" data-demo-pass="Nexvearo@2026" class="vx-btn vx-btn-sm vx-btn-label-primary">Admin</button>
                        <button type="button" data-demo-email="manager@nexvearo.com" data-demo-pass="Nexvearo@2026" class="vx-btn vx-btn-sm vx-btn-label-success">Manager</button>
                        <button type="button" data-demo-email="engineer@nexvearo.com" data-demo-pass="Nexvearo@2026" class="vx-btn vx-btn-sm vx-btn-label-secondary">Engineer</button>
                    </div>
                    <p class="font-mono text-[11px] text-[#6d6b77]">Password: <strong class="text-[#444050]">Nexvearo@2026</strong></p>
                </div>

                <div class="text-center pt-1">
                    <a href="{{ route('home') }}" class="text-sm font-medium text-[#7367f0] hover:underline">
                        ← Back to nexvearo.com
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
