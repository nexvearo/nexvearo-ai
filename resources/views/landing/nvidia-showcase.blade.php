@extends('layouts.landing')

@section('title', 'NVIDIA Technical Showcase — Nexvearo')
@section('meta_description', 'Proposed technical showcase featuring NVIDIA Run:ai, NVIDIA CUDA, NVIDIA NIM, NVIDIA Triton, and NVIDIA Dynamo alongside Nexvearo’s PHP/Laravel and SQL operational application.')

@section('content')
<!-- Hero -->
<section class="mx-2 mt-2 sm:mx-4 md:mx-5">
    <div class="nex-hero-panel relative overflow-hidden rounded-[26px] md:rounded-[38px] xl:rounded-[56px] pt-[152px] sm:pt-[170px] pb-16 sm:pb-20">
        <div class="pointer-events-none absolute inset-0 nex-dot-grid opacity-30"></div>
        <div class="main-container relative z-10 text-center space-y-5 max-w-[880px]">
            <span class="badge bg-white/15 text-white uppercase">Proposed Technical Showcase · BA Section 5</span>
            <h1 class="text-heading-1 font-medium text-white">NVIDIA Accelerated Compute &amp; Inference Stack</h1>
            <p class="mx-auto max-w-[680px] text-base sm:text-lg text-white/85">
                Explore how NVIDIA Run:ai, CUDA, NIM, Triton, and Dynamo form a cohesive architectural vision for GPU orchestration, parallel computing, and scalable AI inference.
            </p>
            <div class="mx-auto inline-flex items-center gap-2 rounded-full border border-white/25 bg-[#0c1f4d]/50 px-4 py-2 text-xs text-white/90">
                <span class="size-2 rounded-full bg-[#76b900]"></span>
                <span>Presented exclusively as a proposed technical showcase — Nexvearo’s operational application uses PHP/Laravel and SQL.</span>
            </div>
        </div>
    </div>
</section>

<!-- Interactive 5-Technology Selector -->
<section class="py-16 sm:py-20 lg:py-24" data-nvidia-stack>
    <div class="main-container space-y-10">
        <div class="max-w-[700px] space-y-3">
            <span class="badge bg-[#e8fbc6] text-[#2a5400] uppercase">Interactive Stack Explorer</span>
            <h2 class="text-heading-2 font-medium text-secondary">Inspect all 5 showcased NVIDIA technologies</h2>
            <p class="text-secondary/65">Select any layer below to review its technical role and how Nexvearo structures related operational records in SQL.</p>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 items-start">
            <!-- Selector List -->
            <div class="lg:col-span-4 space-y-2.5" role="tablist" aria-label="NVIDIA Showcase Technologies">
                @foreach ($nvidiaStack as $key => $tech)
                    <button
                        type="button"
                        role="tab"
                        data-nvidia-btn="{{ $key }}"
                        aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                        class="w-full text-left rounded-2xl border p-4 transition-all duration-200 cursor-pointer {{ $loop->first ? 'bg-[#142e6e] text-white border-[#142e6e] shadow-lg' : 'bg-white text-secondary border-stroke-1 hover:border-[#142e6e]/40' }}"
                    >
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-base font-semibold">{{ $tech['name'] }}</span>
                            <span class="size-2 rounded-full bg-[#76b900]"></span>
                        </div>
                        <p class="mt-1 text-xs opacity-75">{{ $tech['layer'] }}</p>
                    </button>
                @endforeach
            </div>

            <!-- Active Detail Panel -->
            <div class="lg:col-span-8">
                @foreach ($nvidiaStack as $key => $tech)
                    <div
                        id="{{ $key }}"
                        data-nvidia-panel="{{ $key }}"
                        class="scroll-mt-28 rounded-[30px] border border-stroke-1 bg-background-2 p-7 sm:p-10 space-y-6 {{ $loop->first ? '' : 'hidden' }}"
                    >
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <span class="badge bg-[#142e6e] text-white">{{ $tech['layer'] }}</span>
                            <span class="rounded-full bg-[#e8fbc6] px-3 py-1 text-xs font-semibold text-[#2a5400]">{{ $tech['badge'] }}</span>
                        </div>

                        <div class="space-y-2">
                            <h3 class="text-heading-2 font-medium text-secondary">{{ $tech['name'] }}</h3>
                            <p class="text-sm font-semibold text-[#142e6e]">{{ $tech['role'] }}</p>
                            <p class="pt-2 text-base leading-relaxed text-secondary/75">{{ $tech['summary'] }}</p>
                        </div>

                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                            @foreach ($tech['highlights'] as $item)
                                <div class="flex items-start gap-3 rounded-2xl bg-white border border-stroke-1 p-4 text-sm text-secondary/85">
                                    <span class="mt-1 size-2 shrink-0 rounded-full bg-[#76b900]"></span>
                                    <span>{{ $item }}</span>
                                </div>
                            @endforeach
                        </div>

                        <div class="rounded-2xl border border-[#142e6e]/15 bg-[#edf2ff] p-5">
                            <p class="text-xs font-semibold uppercase tracking-wider text-[#142e6e]">Conceptual Alignment with Nexvearo (PHP/Laravel + SQL)</p>
                            <p class="mt-1.5 text-sm leading-relaxed text-[#142e6e]/85">{{ $tech['nexvearo_mapping'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<!-- 3-Tier Technical Architecture Diagram -->
<section id="architecture" class="mx-2 sm:mx-4 md:mx-5 my-8 scroll-mt-24">
    <div class="nex-gradient-panel rounded-[28px] md:rounded-[40px] xl:rounded-[56px] py-16 sm:py-20">
        <div class="main-container space-y-10">
            <div class="mx-auto max-w-[760px] text-center space-y-3">
                <span class="badge bg-white/20 text-white uppercase">Reference Architecture · BA Section 5.2</span>
                <h2 class="text-heading-2 font-medium text-white">How Showcase Layers Relate to the Operational App</h2>
                <p class="text-base text-white/80">A clean conceptual separation between Nexvearo’s live PHP/Laravel control plane and the proposed NVIDIA compute ecosystem.</p>
            </div>

            <div class="space-y-4">
                <!-- Tier 1: Live Operational Application -->
                <div class="rounded-[26px] bg-white p-6 sm:p-8 shadow-xl">
                    <div class="flex flex-wrap items-center justify-between gap-2 pb-4 border-b border-stroke-1">
                        <span class="text-sm font-semibold text-[#142e6e]">Tier 1 — Operational Management Application (Actual MVP)</span>
                        <span class="rounded-full bg-[#e8fbc6] px-3 py-1 text-xs font-semibold text-[#2a5400]">PHP / Laravel + SQL</span>
                    </div>
                    <div class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-4">
                        @foreach (['GPU Node Registry', 'Compute Pool Manager', 'Workload Requests', 'Allocation & Audit Logs'] as $box)
                            <div class="rounded-xl bg-[#edf2ff] p-4 text-center text-sm font-semibold text-[#142e6e]">{{ $box }}</div>
                        @endforeach
                    </div>
                </div>

                <div class="flex justify-center text-white/80 text-xs font-mono uppercase tracking-widest">
                    ↓ Conceptual Governance &amp; Capacity Blueprint ↓
                </div>

                <!-- Tier 2: Proposed Orchestration & Inference -->
                <div class="rounded-[26px] border border-white/25 bg-[#0c1f4d]/80 p-6 sm:p-8 text-white backdrop-blur-md">
                    <div class="flex flex-wrap items-center justify-between gap-2 pb-4 border-b border-white/15">
                        <span class="text-sm font-semibold text-[#83e7ee]">Tier 2 — Proposed Orchestration &amp; Inference Layer</span>
                        <span class="rounded-full bg-white/15 px-3 py-1 text-xs font-semibold text-[#c6f56f]">Proposed Showcase</span>
                    </div>
                    <div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                        @foreach ([
                            ['NVIDIA Run:ai', 'Workload orchestration & pooling'],
                            ['NVIDIA NIM', 'AI inference microservices'],
                            ['NVIDIA Triton', 'Model deployment & serving'],
                            ['NVIDIA Dynamo', 'Distributed scalable inference'],
                        ] as [$name, $desc])
                            <div class="rounded-xl border border-white/15 bg-white/[0.08] p-4">
                                <p class="text-sm font-semibold text-white">{{ $name }}</p>
                                <p class="mt-1 text-xs text-white/65">{{ $desc }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Tier 3: Compute Foundation -->
                <div class="rounded-[26px] border border-white/25 bg-white/15 p-6 text-white backdrop-blur-md flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <p class="font-mono text-xs uppercase tracking-wider text-[#83e7ee]">Tier 3 — Parallel Compute Foundation (Proposed Showcase)</p>
                        <h3 class="text-xl font-semibold mt-1">NVIDIA CUDA &amp; Accelerated GPU Clusters</h3>
                    </div>
                    <span class="shrink-0 rounded-full bg-white px-4 py-2 text-xs font-semibold text-[#142e6e]">H100 / A100 / L40S Taxonomy</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Governance & Enterprise Readiness (BA 5.3) -->
<section class="py-16 sm:py-20">
    <div class="main-container space-y-10">
        <div class="max-w-[700px] space-y-2">
            <span class="badge bg-[#edf2ff] text-[#142e6e] uppercase">BA Section 5.3</span>
            <h2 class="text-heading-2 font-medium text-secondary">Governance &amp; Enterprise Readiness</h2>
        </div>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
            @foreach ([
                ['Structured Records', 'Every GPU node, compute pool, workload request, and allocation event is stored with strict relational integrity in SQL.'],
                ['Role-Based Access', 'Restrict node registration, pool modifications, approvals, and releases according to assigned organizational roles.'],
                ['Historical Audit Trails', 'Maintain immutable chronological logs covering allocation handoffs, status updates, and completed releases.'],
            ] as [$title, $desc])
                <div class="rounded-[24px] border border-stroke-1 bg-background-2 p-7 space-y-3">
                    <span class="flex size-11 items-center justify-center rounded-xl bg-[#142e6e] text-white">
                        <svg class="size-5" viewBox="0 0 20 20" fill="none">
                            <path d="m5 10 3.2 3.2L15 6.5" stroke="#83e7ee" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <h3 class="text-heading-5 font-medium text-secondary">{{ $title }}</h3>
                    <p class="text-sm leading-relaxed text-secondary/70">{{ $desc }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
