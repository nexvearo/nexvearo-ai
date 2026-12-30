@extends('layouts.landing')

@section('title', 'About Nexvearo — AI Infrastructure & Global Operations')
@section('meta_description', 'Founded on 23 November 2023 by Yathurshan Nirojan, Nexvearo operates globally via Nexvearo Technologies, Inc. (San Francisco) and Nexvearo Technologies (Private) Limited (Colombo 04).')

@section('content')
<!-- Hero -->
<section class="mx-2 mt-2 sm:mx-4 md:mx-5">
    <div class="nex-hero-panel relative overflow-hidden rounded-[26px] md:rounded-[38px] xl:rounded-[56px] pt-[152px] sm:pt-[170px] pb-16 sm:pb-20">
        <div class="pointer-events-none absolute inset-0 nex-dot-grid opacity-30"></div>
        <div class="main-container relative z-10 text-center space-y-5 max-w-[820px]">
            <span class="badge bg-white/15 text-white uppercase">About Nexvearo</span>
            <h1 class="text-heading-1 font-medium text-white">Built to bring discipline to shared AI compute</h1>
            <p class="mx-auto max-w-[650px] text-base sm:text-lg text-white/85">
                Founded on 23 November 2023 by Yathurshan Nirojan, Nexvearo empowers infrastructure engineers, DevOps teams, and technical managers to manage GPU capacity with total clarity.
            </p>
        </div>
    </div>
</section>

<!-- Origin & Founder Section -->
<section class="py-16 sm:py-20 lg:py-24">
    <div class="main-container grid grid-cols-1 gap-8 lg:grid-cols-12 items-stretch">
        <div class="lg:col-span-7 rounded-[30px] border border-stroke-1 bg-background-2 p-8 sm:p-10 space-y-5">
            <span class="badge bg-[#edf2ff] text-[#142e6e] uppercase">Our Mission</span>
            <h2 class="text-heading-2 font-medium text-secondary">Visibility before complexity</h2>
            <p class="text-base leading-relaxed text-secondary/75">
                Modern organizations investing heavily in GPU infrastructure face a persistent operational gap: fragmented spreadsheets, ad-hoc allocation requests, and poor oversight over idle versus active compute pools.
            </p>
            <p class="text-base leading-relaxed text-secondary/75">
                Nexvearo addresses this challenge directly with a pragmatic web-based control plane built on PHP/Laravel and relational SQL—structured around GPU resource registration, compute pools, formal workload requests, allocation histories, and capacity dashboards—complemented by a proposed NVIDIA technical showcase illustrating the broader AI compute stack.
            </p>
            <div class="grid grid-cols-2 gap-4 pt-3 sm:grid-cols-3">
                <div class="rounded-2xl bg-white border border-stroke-1 p-4">
                    <p class="text-xs text-secondary/50">Founded Date</p>
                    <p class="mt-1 text-sm font-semibold text-secondary">{{ $company['founded_date'] }}</p>
                </div>
                <div class="rounded-2xl bg-white border border-stroke-1 p-4">
                    <p class="text-xs text-secondary/50">Primary Industry</p>
                    <p class="mt-1 text-sm font-semibold text-secondary">AI Infrastructure</p>
                </div>
                <div class="col-span-2 sm:col-span-1 rounded-2xl bg-white border border-stroke-1 p-4">
                    <p class="text-xs text-secondary/50">Official Domain</p>
                    <p class="mt-1 text-sm font-semibold text-[#142e6e]">{{ $company['domain'] }}</p>
                </div>
            </div>
        </div>

        <div class="lg:col-span-5 rounded-[30px] bg-gradient-to-b from-[#0c1f4d] to-[#1d4094] p-8 sm:p-10 text-white flex flex-col justify-between gap-8">
            <div class="space-y-5">
                <span class="inline-flex rounded-full bg-white/15 px-3 py-1 text-xs font-semibold text-[#83e7ee]">Leadership</span>
                <div class="flex items-center gap-4">
                    <span class="flex size-16 items-center justify-center rounded-2xl bg-[#83e7ee] text-xl font-bold text-[#0c1f4d]">YN</span>
                    <div>
                        <h3 class="text-2xl font-semibold">{{ $company['founder'] }}</h3>
                        <p class="text-sm text-white/75">Founder, Nexvearo</p>
                    </div>
                </div>
                <p class="text-sm leading-relaxed text-white/80">
                    “Reliable AI infrastructure starts with clear ownership, structured records, and transparent capacity oversight. Nexvearo gives teams that exact operational backbone across every GPU pool.”
                </p>
            </div>
            <div class="border-t border-white/15 pt-5 text-xs text-white/65 flex items-center justify-between">
                <span>San Francisco &amp; Colombo</span>
                <span class="font-mono text-[#c6f56f]">Est. 2023</span>
            </div>
        </div>
    </div>
</section>

<!-- Dual Corporate Entities -->
<section class="pb-16 sm:pb-24">
    <div class="main-container space-y-10">
        <div class="text-center max-w-[680px] mx-auto space-y-3">
            <span class="badge bg-[#edf2ff] text-[#142e6e] uppercase">Global Corporate Structure</span>
            <h2 class="text-heading-2 font-medium text-secondary">Two offices, one unified platform</h2>
            <p class="text-secondary/65">Nexvearo operates legally in both the United States and Sri Lanka to support global AI infrastructure teams.</p>
        </div>

        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
            @foreach ($offices as $office)
                <div class="rounded-[28px] border border-stroke-1 bg-white p-8 shadow-sm space-y-5">
                    <div class="flex items-center justify-between">
                        <span class="rounded-full bg-[#edf2ff] px-3 py-1 text-xs font-semibold text-[#142e6e]">{{ $office['region'] }}</span>
                        <span class="font-mono text-xs font-bold text-secondary/50">{{ $office['code'] }}</span>
                    </div>
                    <div>
                        <h3 class="text-heading-4 font-medium text-secondary">{{ $office['legal_name'] }}</h3>
                        <p class="text-sm text-secondary/55 mt-1">{{ $office['label'] }}</p>
                    </div>
                    <div class="space-y-3 rounded-2xl bg-background-2 border border-stroke-1 p-5 text-sm">
                        <div class="flex items-start gap-3">
                            <svg class="mt-0.5 size-4 shrink-0 text-[#142e6e]" viewBox="0 0 20 20" fill="none">
                                <path d="M10 18s6-5.2 6-10a6 6 0 1 0-12 0c0 4.8 6 10 6 10Z" stroke="currentColor" stroke-width="1.6"/>
                                <circle cx="10" cy="8" r="2" stroke="currentColor" stroke-width="1.6"/>
                            </svg>
                            <span class="text-secondary/85">{{ $office['address'] }}</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <svg class="size-4 shrink-0 text-[#142e6e]" viewBox="0 0 20 20" fill="none">
                                <path d="M3.5 4.5h3l1.5 4-2 1.2a11 11 0 0 0 4.3 4.3L11.5 12l4 1.5v3a1.5 1.5 0 0 1-1.5 1.5A12.5 12.5 0 0 1 2 6a1.5 1.5 0 0 1 1.5-1.5Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                            </svg>
                            <a href="tel:{{ $office['phone_href'] }}" class="font-mono font-medium text-[#142e6e] hover:underline">{{ $office['phone'] }}</a>
                        </div>
                        <p class="text-xs text-secondary/55 pt-1 border-t border-stroke-1">{{ $office['hours'] }} · {{ $office['timezone'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
