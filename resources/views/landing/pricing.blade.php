@extends('layouts.landing')

@section('title', 'Pricing Plans — Nexvearo')
@section('meta_description', 'Transparent subscription plans for Nexvearo scaled by managed GPU resources, compute pools, workload requests, user seats, and enterprise governance features.')

@section('content')
<!-- Hero -->
<section class="mx-2 mt-2 sm:mx-4 md:mx-5">
    <div class="nex-hero-panel relative overflow-hidden rounded-[26px] md:rounded-[38px] xl:rounded-[56px] pt-[152px] sm:pt-[170px] pb-16 sm:pb-20">
        <div class="pointer-events-none absolute inset-0 nex-dot-grid opacity-30"></div>
        <div class="main-container relative z-10 text-center space-y-5 max-w-[780px]">
            <span class="badge bg-white/15 text-white uppercase">Subscription Plans · BA Section 1.2</span>
            <h1 class="text-heading-1 font-medium text-white">Predictable pricing scaled to your GPU fleet</h1>
            <p class="mx-auto max-w-[600px] text-base sm:text-lg text-white/85">
                Start with structured resource registration and grow into unlimited compute pools, workload approvals, RBAC governance, and multi-region support.
            </p>
            <!-- Billing Toggle -->
            <div data-billing-toggle class="mx-auto mt-4 inline-flex items-center gap-1 rounded-full bg-white/95 p-1.5 shadow-lg">
                <button type="button" data-billing-btn="monthly" aria-pressed="true" class="rounded-full bg-[#142e6e] px-5 py-2 text-sm font-medium text-white transition-colors cursor-pointer">
                    Monthly
                </button>
                <button type="button" data-billing-btn="annual" aria-pressed="false" class="rounded-full px-5 py-2 text-sm font-medium text-secondary/70 transition-colors cursor-pointer">
                    Annual <span class="ml-1 rounded-full bg-[#e8fbc6] px-2 py-0.5 text-[10px] font-bold text-[#2a5400]">Save 19%</span>
                </button>
            </div>
        </div>
    </div>
</section>

<!-- Pricing Cards -->
<section class="py-16 sm:py-20">
    <div class="main-container space-y-6">
        @if (session('status'))
            <div role="alert" class="mx-auto max-w-2xl rounded-2xl border border-[#76b900]/40 bg-[#e8fbc6] px-5 py-3.5 text-center text-sm font-medium text-[#224200]">
                {{ session('status') }}
            </div>
        @endif
        @if (session('error'))
            <div role="alert" class="mx-auto max-w-2xl rounded-2xl border border-red-200 bg-red-50 px-5 py-3.5 text-center text-sm font-medium text-red-700">
                {{ session('error') }}
            </div>
        @endif

        <div class="grid grid-cols-1 gap-5 lg:grid-cols-3 items-stretch">
            @foreach ($plans as $plan)
                <div class="flex flex-col justify-between rounded-[30px] p-8 {{ $plan['highlighted'] ? 'bg-[#142e6e] text-white shadow-[0_28px_70px_-24px_rgba(20,46,110,0.45)] ring-4 ring-[#edf2ff]' : 'bg-background-2 text-secondary border border-stroke-1' }}">
                    <div class="space-y-5">
                        <div class="flex items-center justify-between">
                            <h2 class="text-heading-4 font-medium">{{ $plan['name'] }}</h2>
                            <span class="rounded-full px-3 py-1 text-[11px] font-semibold {{ $plan['highlighted'] ? 'bg-[#c6f56f] text-[#1a1a1c]' : 'bg-white border border-stroke-1 text-[#142e6e]' }}">
                                {{ $plan['badge'] }}
                            </span>
                        </div>
                        <p class="text-sm leading-relaxed {{ $plan['highlighted'] ? 'text-white/75' : 'text-secondary/65' }}">
                            {{ $plan['description'] }}
                        </p>

                        <div class="py-4 border-y {{ $plan['highlighted'] ? 'border-white/15' : 'border-stroke-1' }}">
                            @if ($plan['monthly'])
                                <p class="text-5xl font-semibold tracking-tight" data-price-monthly="{{ $plan['monthly'] }}" data-price-annual="{{ $plan['annual'] }}">
                                    ${{ $plan['monthly'] }}
                                </p>
                                <p class="mt-1 text-xs {{ $plan['highlighted'] ? 'text-[#83e7ee]' : 'text-secondary/55' }}" data-billing-period>per month, billed monthly</p>
                            @else
                                <p class="text-5xl font-semibold tracking-tight">Custom</p>
                                <p class="mt-1 text-xs {{ $plan['highlighted'] ? 'text-[#83e7ee]' : 'text-secondary/55' }}">Tailored to fleet &amp; governance SLA</p>
                            @endif
                        </div>

                        <ul class="space-y-3 pt-1">
                            @foreach ($plan['limits'] as $limit)
                                <li class="flex items-start gap-2.5 text-sm">
                                    <span class="mt-0.5 flex size-5 shrink-0 items-center justify-center rounded-full {{ $plan['highlighted'] ? 'bg-white/15 text-[#c6f56f]' : 'bg-[#142e6e] text-white' }}">
                                        <svg class="size-3" viewBox="0 0 16 16" fill="none">
                                            <path d="M3.5 8.5 6.5 11.5 12.5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </span>
                                    <span class="{{ $plan['highlighted'] ? 'text-white/90' : 'text-secondary/80' }}">{{ $limit }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="pt-8">
                        @if ($plan['monthly'])
                            <form action="{{ route('pricing.checkout') }}" method="POST">
                                @csrf
                                <input type="hidden" name="plan" value="{{ $plan['slug'] }}">
                                <input type="hidden" name="billing" value="monthly" data-billing-input>
                                <x-btn-v3 type="submit" :variant="$plan['highlighted'] ? 'white' : 'secondary'" class="w-full justify-center">
                                    {{ $plan['cta'] }}
                                </x-btn-v3>
                            </form>
                        @else
                            <x-btn-v3 :href="route('contact')" :variant="$plan['highlighted'] ? 'white' : 'secondary'" class="w-full justify-center">
                                {{ $plan['cta'] }}
                            </x-btn-v3>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Feature Comparison Table -->
<section class="pb-16 sm:pb-24">
    <div class="main-container space-y-8">
        <h2 class="text-heading-3 font-medium text-secondary text-center">Compare plan capabilities</h2>
        <div class="overflow-hidden rounded-[26px] border border-stroke-1 bg-white">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[640px] text-left text-sm">
                    <thead class="bg-background-3 text-xs uppercase tracking-wider text-secondary/60">
                        <tr>
                            <th class="px-6 py-4 font-semibold">Feature</th>
                            <th class="px-6 py-4 font-semibold">Starter Cluster</th>
                            <th class="px-6 py-4 font-semibold text-[#142e6e]">Growth Pools</th>
                            <th class="px-6 py-4 font-semibold">Enterprise Dedicated</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stroke-1">
                        @foreach ([
                            ['Managed GPU Nodes', 'Up to 16', 'Up to 128', 'Unlimited'],
                            ['Compute Pools', '4 Pools', 'Unlimited', 'Unlimited + Multi-Site'],
                            ['Workload Requests', '50 / month', 'Unlimited', 'Unlimited'],
                            ['Allocation History & Release Logs', 'Included', 'Included + Export', 'Custom Retention'],
                            ['RBAC & Activity Auditing', 'Basic Roles', 'Full RBAC', 'Custom Policies'],
                            ['Support Hubs', 'Email Support', 'US & SL Priority', 'Dedicated SLA'],
                        ] as [$feat, $s, $g, $e])
                            <tr>
                                <td class="px-6 py-4 font-medium text-secondary">{{ $feat }}</td>
                                <td class="px-6 py-4 text-secondary/70">{{ $s }}</td>
                                <td class="px-6 py-4 font-semibold text-[#142e6e] bg-[#edf2ff]/45">{{ $g }}</td>
                                <td class="px-6 py-4 text-secondary/70">{{ $e }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
@endsection
