@extends('layouts.landing')

@section('title', 'Nexvearo — AI GPU Workload Orchestration & Compute Resource Optimization')
@section('meta_description', 'Centralize GPU node registration, compute pool management, workload requests, allocation tracking, and capacity reporting with Nexvearo. Featuring the proposed NVIDIA technical showcase.')

@section('content')
<!-- ============================================================
     SECTION 1: HERO (Rounded navy-to-ice-blue gradient frame)
============================================================ -->
<section class="mx-2 mt-2 sm:mx-4 md:mx-5">
    <div class="nex-hero-panel relative overflow-hidden rounded-[26px] md:rounded-[38px] xl:rounded-[56px] pt-[152px] sm:pt-[168px] lg:pt-[192px] pb-12 sm:pb-16 lg:pb-20">
        <!-- Subtle architectural grid overlay -->
        <div class="pointer-events-none absolute inset-0 nex-dot-grid opacity-30"></div>

        <div class="main-container relative z-10">
            <!-- Top trust badge row -->
            <div data-reveal class="flex flex-wrap items-center justify-center gap-3">
                <div class="flex -space-x-2.5">
                    <span class="flex size-9 items-center justify-center rounded-full bg-[#83e7ee] text-xs font-bold text-[#142e6e] ring-2 ring-white/90">AI</span>
                    <span class="flex size-9 items-center justify-center rounded-full bg-[#c6f56f] text-xs font-bold text-[#1a1a1c] ring-2 ring-white/90">DO</span>
                    <span class="flex size-9 items-center justify-center rounded-full bg-white text-xs font-bold text-[#142e6e] ring-2 ring-white/90">CA</span>
                    <span class="flex size-9 items-center justify-center rounded-full bg-[#1a1a1c] text-xs font-bold text-white ring-2 ring-white/90">TM</span>
                </div>
                <div class="rounded-full border border-white/25 bg-white/10 px-4 py-1.5 backdrop-blur-md">
                    <p class="text-xs sm:text-sm font-medium text-white">
                        Built for AI Infrastructure, DevOps &amp; Cloud Admin Teams
                    </p>
                </div>
            </div>

            <!-- Hero headline + subcopy -->
            <div class="mx-auto mt-7 max-w-[880px] text-center space-y-5">
                <h1 data-reveal data-delay="0.08" class="text-heading-1 font-medium text-white">
                    Smarter GPU Scheduling for the Next Generation of AI.
                </h1>
                <p data-reveal data-delay="0.14" class="mx-auto max-w-[680px] text-base sm:text-lg leading-relaxed text-white/85">
                    Intelligently manage GPU workloads, allocate compute resources, and optimize infrastructure utilization through a centralized orchestration platform built to support demanding AI workloads and scalable computing operations.
                </p>
            </div>

            <!-- Dual btn-v3 CTAs -->
            <div data-reveal data-delay="0.2" class="mt-8 flex flex-col items-center justify-center gap-3 sm:flex-row sm:gap-4">
                <x-btn-v3 :href="route('contact')" variant="white">Request Platform Demo</x-btn-v3>
                <x-btn-v3 :href="route('nvidia.showcase')" variant="secondary">Explore NVIDIA Showcase</x-btn-v3>
            </div>

            <!-- Elevated Nexvearo Control Plane Preview Card -->
            <div data-reveal data-delay="0.26" class="mx-auto mt-12 max-w-[1100px] sm:mt-16">
                <div class="rounded-[28px] border border-white/60 bg-white/75 p-2 shadow-[0_32px_90px_-30px_rgba(12,31,77,0.45)] backdrop-blur-xl sm:p-2.5">
                    <div class="overflow-hidden rounded-[22px] border border-stroke-1 bg-white">
                        <!-- Mockup Window Header -->
                        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-stroke-1 bg-background-2 px-5 py-3.5">
                            <div class="flex items-center gap-3">
                                <div class="flex items-center gap-1.5">
                                    <span class="size-2.5 rounded-full bg-[#ff7b72]"></span>
                                    <span class="size-2.5 rounded-full bg-[#f9c74f]"></span>
                                    <span class="size-2.5 rounded-full bg-[#76b900]"></span>
                                </div>
                                <span class="font-mono text-xs font-medium text-secondary/60">nexvearo.com / console / capacity-overview</span>
                            </div>
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-[#edf2ff] px-3 py-1 text-[11px] font-semibold text-[#142e6e]">
                                <span class="size-1.5 rounded-full bg-[#76b900]"></span>
                                Illustrative Sample Inventory
                            </span>
                        </div>

                        <!-- Mockup Content Grid -->
                        <div class="grid grid-cols-12 gap-4 p-5 sm:p-6">
                            <!-- Top KPI Strip -->
                            <div class="col-span-6 lg:col-span-3 rounded-2xl border border-stroke-1 bg-background-2 p-4">
                                <p class="text-xs font-medium text-secondary/55">Registered GPUs</p>
                                <p class="mt-1 text-2xl sm:text-3xl font-semibold tracking-tight text-secondary">128</p>
                                <p class="mt-1 text-[11px] font-medium text-[#142e6e]">Across 4 Compute Pools</p>
                            </div>
                            <div class="col-span-6 lg:col-span-3 rounded-2xl border border-stroke-1 bg-background-2 p-4">
                                <p class="text-xs font-medium text-secondary/55">Allocated Capacity</p>
                                <p class="mt-1 text-2xl sm:text-3xl font-semibold tracking-tight text-[#142e6e]">96 <span class="text-sm font-medium text-secondary/45">GPUs</span></p>
                                <div class="mt-2 h-1.5 w-full overflow-hidden rounded-full bg-[#dfe4eb]">
                                    <div class="h-full w-3/4 rounded-full bg-[#142e6e]"></div>
                                </div>
                            </div>
                            <div class="col-span-6 lg:col-span-3 rounded-2xl border border-stroke-1 bg-background-2 p-4">
                                <p class="text-xs font-medium text-secondary/55">Available Capacity</p>
                                <p class="mt-1 text-2xl sm:text-3xl font-semibold tracking-tight text-secondary">32 <span class="text-sm font-medium text-secondary/45">GPUs</span></p>
                                <p class="mt-1 text-[11px] font-medium text-[#2d6a00]">Ready for Assignment</p>
                            </div>
                            <div class="col-span-6 lg:col-span-3 rounded-2xl border border-stroke-1 bg-[#142e6e] p-4 text-white">
                                <p class="text-xs font-medium text-white/70">Active Workloads</p>
                                <p class="mt-1 text-2xl sm:text-3xl font-semibold tracking-tight">18</p>
                                <p class="mt-1 text-[11px] font-medium text-[#83e7ee]">5 Pending Review</p>
                            </div>

                            <!-- Left: Compute Pool Allocation Bars -->
                            <div class="col-span-12 lg:col-span-5 rounded-2xl border border-stroke-1 bg-white p-4 space-y-4">
                                <div class="flex items-center justify-between">
                                    <h3 class="text-sm font-semibold text-secondary">Compute Pool Utilization</h3>
                                    <span class="font-mono text-[11px] text-secondary/45">compute_pools</span>
                                </div>
                                @foreach ([
                                    ['pool' => 'Training-Prod', 'dept' => 'Foundation Models', 'used' => 42, 'total' => 48, 'pct' => 88, 'bar' => 'bg-[#142e6e]'],
                                    ['pool' => 'Inference-US', 'dept' => 'San Francisco API', 'used' => 28, 'total' => 32, 'pct' => 88, 'bar' => 'bg-[#2a55b8]'],
                                    ['pool' => 'Research-SL', 'dept' => 'Colombo R&D Lab', 'used' => 18, 'total' => 32, 'pct' => 56, 'bar' => 'bg-[#83e7ee]'],
                                    ['pool' => 'Staging-Eval', 'dept' => 'QA & Benchmarks', 'used' => 8, 'total' => 16, 'pct' => 50, 'bar' => 'bg-[#c6f56f]'],
                                ] as $row)
                                    <div class="space-y-1.5">
                                        <div class="flex items-center justify-between text-xs">
                                            <div>
                                                <span class="font-semibold text-secondary">{{ $row['pool'] }}</span>
                                                <span class="ml-1.5 text-secondary/45">{{ $row['dept'] }}</span>
                                            </div>
                                            <span class="font-mono font-medium text-secondary">{{ $row['used'] }}/{{ $row['total'] }}</span>
                                        </div>
                                        <div class="h-2 w-full overflow-hidden rounded-full bg-background-4">
                                            <div class="h-full rounded-full {{ $row['bar'] }}" style="width: {{ $row['pct'] }}%"></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <!-- Right: GPU Node Inventory Table -->
                            <div class="col-span-12 lg:col-span-7 overflow-hidden rounded-2xl border border-stroke-1 bg-white">
                                <div class="flex items-center justify-between border-b border-stroke-1 px-4 py-3">
                                    <h3 class="text-sm font-semibold text-secondary">GPU Node Registry &amp; Workload Queue</h3>
                                    <span class="font-mono text-[11px] text-secondary/45">gpu_nodes · allocations</span>
                                </div>
                                <div class="overflow-x-auto">
                                    <table class="w-full min-w-[460px] text-left text-xs">
                                        <thead class="bg-background-2 text-[11px] uppercase tracking-wider text-secondary/50">
                                            <tr>
                                                <th class="px-4 py-2.5 font-medium">Node / Hardware</th>
                                                <th class="px-4 py-2.5 font-medium">Pool</th>
                                                <th class="px-4 py-2.5 font-medium">Workload Owner</th>
                                                <th class="px-4 py-2.5 font-medium">Status</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-stroke-1">
                                            <tr>
                                                <td class="px-4 py-3 font-medium text-secondary">gpu-us-01 <span class="block font-mono text-[10px] text-secondary/45">8× H100 SXM5 · 640GB</span></td>
                                                <td class="px-4 py-3 text-secondary/75">Training-Prod</td>
                                                <td class="px-4 py-3 text-secondary/75">LLM Pretrain Team</td>
                                                <td class="px-4 py-3"><span class="inline-flex rounded-full bg-[#edf2ff] px-2.5 py-0.5 font-semibold text-[#142e6e]">Allocated</span></td>
                                            </tr>
                                            <tr>
                                                <td class="px-4 py-3 font-medium text-secondary">gpu-us-04 <span class="block font-mono text-[10px] text-secondary/45">8× A100 80GB · 640GB</span></td>
                                                <td class="px-4 py-3 text-secondary/75">Inference-US</td>
                                                <td class="px-4 py-3 text-secondary/75">Model Serving Ops</td>
                                                <td class="px-4 py-3"><span class="inline-flex rounded-full bg-[#e8fbc6] px-2.5 py-0.5 font-semibold text-[#2a5400]">Running</span></td>
                                            </tr>
                                            <tr>
                                                <td class="px-4 py-3 font-medium text-secondary">gpu-lk-02 <span class="block font-mono text-[10px] text-secondary/45">4× L40S 48GB · 192GB</span></td>
                                                <td class="px-4 py-3 text-secondary/75">Research-SL</td>
                                                <td class="px-4 py-3 text-secondary/75">Vision R&amp;D Queue</td>
                                                <td class="px-4 py-3"><span class="inline-flex rounded-full bg-[#fdf7bc] px-2.5 py-0.5 font-semibold text-[#6b5300]">Queued</span></td>
                                            </tr>
                                            <tr>
                                                <td class="px-4 py-3 font-medium text-secondary">gpu-lk-05 <span class="block font-mono text-[10px] text-secondary/45">4× A100 80GB · 320GB</span></td>
                                                <td class="px-4 py-3 text-secondary/75">Staging-Eval</td>
                                                <td class="px-4 py-3 text-secondary/75">Unassigned</td>
                                                <td class="px-4 py-3"><span class="inline-flex rounded-full bg-background-3 px-2.5 py-0.5 font-semibold text-secondary/70">Available</span></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     SECTION 2: ECOSYSTEM & ARCHITECTURE MARQUEE
============================================================ -->
<section class="py-12 sm:py-16 lg:py-20" aria-label="Technology and infrastructure foundation">
    <div class="main-container space-y-8">
        <p data-reveal class="text-center text-sm font-semibold uppercase tracking-[0.14em] text-secondary/45">
            Architected for Modern AI Infrastructure &amp; Proposed NVIDIA Stack
        </p>

        <div class="marquee-viewport py-2">
            <div class="marquee-track">
                @php
                    $marqueeItems = [
                        ['label' => 'NVIDIA Run:ai', 'tag' => 'Orchestration'],
                        ['label' => 'NVIDIA CUDA', 'tag' => 'Parallel Compute'],
                        ['label' => 'NVIDIA NIM', 'tag' => 'Microservices'],
                        ['label' => 'NVIDIA Triton', 'tag' => 'Model Serving'],
                        ['label' => 'NVIDIA Dynamo', 'tag' => 'Scaled Inference'],
                        ['label' => 'PHP / Laravel Core', 'tag' => 'Operational App'],
                        ['label' => 'Relational SQL Audit', 'tag' => 'Normalized Data'],
                        ['label' => 'RBAC Governance', 'tag' => 'Role Access'],
                    ];
                @endphp
                @for ($loopCopy = 0; $loopCopy < 2; $loopCopy++)
                    @foreach ($marqueeItems as $item)
                        <div class="flex shrink-0 items-center gap-3 rounded-2xl border border-stroke-1 bg-background-2 px-5 py-3">
                            <span class="size-2 rounded-full bg-[#142e6e]"></span>
                            <span class="text-sm font-semibold text-secondary whitespace-nowrap">{{ $item['label'] }}</span>
                            <span class="rounded-full bg-white px-2.5 py-0.5 text-[11px] font-medium text-secondary/55 border border-stroke-1">{{ $item['tag'] }}</span>
                        </div>
                    @endforeach
                @endfor
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     SECTION 3: 5-TAB INTERACTIVE CORE PLATFORM MODULES
============================================================ -->
<section class="py-14 sm:py-20 lg:py-24" id="core-modules">
    <div class="main-container">
        <div class="mx-auto max-w-[780px] text-center space-y-3 mb-10 sm:mb-12">
            <span data-reveal class="badge bg-[#edf2ff] text-[#142e6e] uppercase">Core Platform Modules</span>
            <h2 data-reveal data-delay="0.06" class="text-heading-2 font-medium text-secondary">
                Intelligent Capabilities That Put Every GPU Resource to Work
            </h2>
            <p data-reveal data-delay="0.12" class="text-base sm:text-lg text-secondary/65">
                Manage complex AI computing operations through one connected platform. From GPU workload scheduling to resource optimization, our capabilities help teams improve infrastructure utilization, coordinate compute tasks, and maintain efficient AI workload operations.
            </p>
        </div>

        <div data-tabs class="space-y-8">
            <!-- Pill Tab Bar -->
            <div role="tablist" aria-label="Core platform modules" class="mx-auto grid max-w-[980px] grid-cols-2 gap-1.5 rounded-3xl bg-background-3 p-1.5 sm:grid-cols-3 lg:grid-cols-5 lg:rounded-full">
                @foreach ($modules as $key => $mod)
                    <button
                        type="button"
                        role="tab"
                        data-tab-btn="{{ $key }}"
                        aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                        class="rounded-2xl lg:rounded-full px-4 py-3 text-sm font-medium transition-all duration-200 cursor-pointer {{ $loop->first ? 'bg-[#142e6e] text-white shadow-sm' : 'bg-white text-secondary/70 hover:text-secondary' }}"
                    >
                        {{ $mod['tab'] }}
                    </button>
                @endforeach
            </div>

            <!-- Tab Panels -->
            @foreach ($modules as $key => $mod)
                <div
                    role="tabpanel"
                    data-tab-panel="{{ $key }}"
                    class="tab-panel {{ $loop->first ? 'is-active' : '' }} grid-cols-12 items-center gap-8 rounded-[32px] border border-stroke-1 bg-background-2 p-6 sm:p-10 lg:p-12"
                >
                    <div class="col-span-12 lg:col-span-6 space-y-6">
                        <span class="inline-flex items-center gap-2 rounded-full bg-white border border-stroke-1 px-3 py-1 text-xs font-semibold text-[#142e6e]">
                            {{ $mod['badge'] }}
                        </span>
                        <h3 class="text-heading-3 font-medium text-secondary">{{ $mod['heading'] }}</h3>
                        <p class="text-base leading-relaxed text-secondary/70">{{ $mod['summary'] }}</p>

                        <ul class="space-y-3">
                            @foreach ($mod['features'] as $feature)
                                <li class="flex items-start gap-3 text-sm sm:text-[15px] text-secondary/85">
                                    <span class="mt-0.5 flex size-5 shrink-0 items-center justify-center rounded-full bg-[#142e6e] text-white">
                                        <svg class="size-3" viewBox="0 0 16 16" fill="none">
                                            <path d="M3.5 8.5 6.5 11.5 12.5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </span>
                                    <span>{{ $feature }}</span>
                                </li>
                            @endforeach
                        </ul>

                        <div class="pt-2 flex flex-wrap items-center gap-4">
                            <x-btn-v3 :href="route('platform') . '#module-' . $mod['id']" variant="secondary" size="sm">Explore Module Details</x-btn-v3>
                            <span class="font-mono text-xs text-secondary/50">SQL Table: <strong class="text-secondary/80">{{ $mod['sql_table'] }}</strong></span>
                        </div>
                    </div>

                    <!-- Bespoke UI Preview Card per Module -->
                    <div class="col-span-12 lg:col-span-6">
                        <div class="rounded-[24px] bg-white p-6 shadow-[0_24px_56px_-28px_rgba(20,46,110,0.22)] border border-stroke-1 space-y-5">
                            <div class="flex items-center justify-between border-b border-stroke-1 pb-4">
                                <div>
                                    <p class="text-xs font-medium uppercase tracking-wider text-secondary/45">{{ $mod['metric_label'] }}</p>
                                    <p class="text-2xl font-semibold text-[#142e6e] mt-0.5">{{ $mod['metric_value'] }}</p>
                                </div>
                                <span class="rounded-xl bg-[#edf2ff] px-3 py-1.5 font-mono text-xs font-semibold text-[#142e6e]">{{ $mod['sql_table'] }}</span>
                            </div>

                            @if ($key === 'resources')
                                <div class="space-y-3">
                                    @foreach ([
                                        ['host' => 'nv-h100-node-01', 'spec' => '8× H100 · 640GB VRAM · NVLink', 'state' => 'Allocated', 'badge' => 'bg-[#edf2ff] text-[#142e6e]'],
                                        ['host' => 'nv-a100-node-07', 'spec' => '8× A100 · 640GB VRAM · PCIe Gen4', 'state' => 'Available', 'badge' => 'bg-[#e8fbc6] text-[#2d5700]'],
                                        ['host' => 'nv-l40s-node-12', 'spec' => '4× L40S · 192GB VRAM · Dual 100G', 'state' => 'Maintenance', 'badge' => 'bg-[#fdf7bc] text-[#6b5300]'],
                                    ] as $n)
                                        <div class="flex items-center justify-between rounded-xl border border-stroke-1 bg-background-2 px-4 py-3">
                                            <div>
                                                <p class="font-mono text-xs font-semibold text-secondary">{{ $n['host'] }}</p>
                                                <p class="text-[11px] text-secondary/55 mt-0.5">{{ $n['spec'] }}</p>
                                            </div>
                                            <span class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $n['badge'] }}">{{ $n['state'] }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            @elseif ($key === 'pools')
                                <div class="grid grid-cols-2 gap-3">
                                    @foreach ([
                                        ['name' => 'Training-Prod', 'cap' => '48 GPUs', 'util' => '88%', 'w' => '88%'],
                                        ['name' => 'Inference-US', 'cap' => '32 GPUs', 'util' => '82%', 'w' => '82%'],
                                        ['name' => 'Research-SL', 'cap' => '32 GPUs', 'util' => '56%', 'w' => '56%'],
                                        ['name' => 'Staging-Eval', 'cap' => '16 GPUs', 'util' => '50%', 'w' => '50%'],
                                    ] as $p)
                                        <div class="rounded-xl border border-stroke-1 bg-background-2 p-4 space-y-2">
                                            <p class="text-sm font-semibold text-secondary">{{ $p['name'] }}</p>
                                            <p class="font-mono text-xs text-secondary/55">{{ $p['cap'] }}</p>
                                            <div class="h-1.5 w-full rounded-full bg-stroke-1 overflow-hidden">
                                                <div class="h-full rounded-full bg-[#142e6e]" style="width: {{ $p['w'] }}"></div>
                                            </div>
                                            <p class="text-[11px] font-semibold text-[#142e6e]">{{ $p['util'] }} assigned</p>
                                        </div>
                                    @endforeach
                                </div>
                            @elseif ($key === 'workloads')
                                <div class="space-y-3">
                                    @foreach ([
                                        ['title' => 'Customer Support LLM Fine-Tune', 'owner' => 'A. Perera', 'req' => '8× A100', 'prio' => 'High Priority', 'pcls' => 'bg-[#142e6e] text-white'],
                                        ['title' => 'Batch Embeddings Pipeline v3', 'owner' => 'R. Silva', 'req' => '4× L40S', 'prio' => 'Standard', 'pcls' => 'bg-background-3 text-secondary'],
                                        ['title' => 'Multimodal Eval Benchmark', 'owner' => 'K. Patel', 'req' => '8× H100', 'prio' => 'Review', 'pcls' => 'bg-[#fdf7bc] text-[#6b5300]'],
                                    ] as $w)
                                        <div class="rounded-xl border border-stroke-1 bg-background-2 p-3.5 flex items-center justify-between gap-3">
                                            <div>
                                                <p class="text-xs sm:text-sm font-semibold text-secondary">{{ $w['title'] }}</p>
                                                <p class="text-[11px] text-secondary/55 mt-0.5">Owner: {{ $w['owner'] }} · Request: {{ $w['req'] }}</p>
                                            </div>
                                            <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $w['pcls'] }}">{{ $w['prio'] }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            @elseif ($key === 'allocations')
                                <div class="relative space-y-4 pl-6 before:absolute before:left-[9px] before:top-2 before:bottom-2 before:w-px before:bg-stroke-1">
                                    @foreach ([
                                        ['event' => 'Workload Approved', 'detail' => 'REQ-2041 cleared by Cloud Admin', 'time' => '09:12 UTC', 'dot' => 'bg-[#83e7ee]'],
                                        ['event' => 'GPU Nodes Assigned', 'detail' => 'nv-h100-node-01 locked to Training-Prod', 'time' => '09:18 UTC', 'dot' => 'bg-[#142e6e]'],
                                        ['event' => 'Execution Completed', 'detail' => 'Run finished · 14h 22m total hold', 'time' => '23:40 UTC', 'dot' => 'bg-[#76b900]'],
                                        ['event' => 'Capacity Released', 'detail' => '8× H100 returned to Available pool', 'time' => '23:42 UTC', 'dot' => 'bg-[#1a1a1c]'],
                                    ] as $ev)
                                        <div class="relative rounded-xl border border-stroke-1 bg-background-2 px-4 py-2.5">
                                            <span class="absolute -left-[20px] top-4 size-2.5 rounded-full {{ $ev['dot'] }} ring-4 ring-white"></span>
                                            <div class="flex items-center justify-between gap-2">
                                                <p class="text-xs font-semibold text-secondary">{{ $ev['event'] }}</p>
                                                <span class="font-mono text-[10px] text-secondary/45">{{ $ev['time'] }}</span>
                                            </div>
                                            <p class="text-[11px] text-secondary/60 mt-0.5">{{ $ev['detail'] }}</p>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="space-y-3">
                                    @foreach ([
                                        ['role' => 'Infrastructure Admin', 'perm' => 'Register nodes, pools, users & audit export', 'access' => 'Full Control'],
                                        ['role' => 'Cloud / Ops Manager', 'perm' => 'Approve workloads & record GPU allocations', 'access' => 'Approve & Assign'],
                                        ['role' => 'AI Engineer', 'perm' => 'Submit workload requests & inspect pool status', 'access' => 'Request & View'],
                                    ] as $r)
                                        <div class="rounded-xl border border-stroke-1 bg-background-2 p-3.5 flex items-center justify-between gap-3">
                                            <div>
                                                <p class="text-xs sm:text-sm font-semibold text-secondary">{{ $r['role'] }}</p>
                                                <p class="text-[11px] text-secondary/55 mt-0.5">{{ $r['perm'] }}</p>
                                            </div>
                                            <span class="shrink-0 rounded-lg bg-white border border-stroke-1 px-2.5 py-1 text-[11px] font-semibold text-[#142e6e]">{{ $r['access'] }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ============================================================
     SECTION 4: WHY CHOOSE NEXVEARO (Rounded gradient + 4 stat cards)
============================================================ -->
<section class="mx-2 sm:mx-4 md:mx-5 my-12">
    <div class="nex-gradient-panel overflow-hidden rounded-[28px] md:rounded-[40px] xl:rounded-[56px] py-16 sm:py-20 lg:py-24">
        <div class="main-container space-y-12 lg:space-y-16">
            <!-- Header row -->
            <div class="flex flex-col items-start justify-between gap-6 lg:flex-row lg:items-end">
                <div class="max-w-[740px] space-y-4">
                    <span data-reveal class="badge bg-white/15 text-white uppercase">Why Nexvearo</span>
                    <h2 data-reveal data-delay="0.06" class="text-heading-2 font-medium text-white">
                        Bringing Intelligence and Control to Every GPU Computing Operation
                    </h2>
                    <p data-reveal data-delay="0.12" class="text-base sm:text-lg text-white/80 max-w-[650px]">
                        Managing AI infrastructure requires more than computing power. Our platform brings workload orchestration, resource allocation, GPU monitoring, and compute optimization together.
                    </p>
                </div>
                <div data-reveal data-delay="0.18">
                    <x-btn-v3 :href="route('about')" variant="white">About Our Company</x-btn-v3>
                </div>
            </div>

            <!-- Central GPU Topology Pipeline Diagram Banner -->
            <div data-reveal class="rounded-[28px] border border-white/25 bg-[#0c1f4d]/85 p-6 sm:p-8 lg:p-10 text-white shadow-2xl backdrop-blur-md">
                <div class="flex flex-wrap items-center justify-between gap-3 pb-6 border-b border-white/10">
                    <div>
                        <p class="font-mono text-xs uppercase tracking-widest text-[#83e7ee]">End-to-End Operational Flow</p>
                        <h3 class="text-xl sm:text-2xl font-medium mt-1">From Node Registration to Allocation Release</h3>
                    </div>
                    <span class="rounded-full bg-white/10 px-3.5 py-1 text-xs font-medium text-[#c6f56f]">PHP / Laravel + SQL Control Plane</span>
                </div>

                <div class="mt-8 grid grid-cols-1 gap-4 md:grid-cols-4">
                    @foreach ([
                        ['step' => '01', 'title' => 'Connect Your Compute Infrastructure', 'desc' => 'Bring your available GPU resources and computing infrastructure into one centralized environment to establish a clear view of your compute capacity.', 'accent' => 'text-[#83e7ee]'],
                        ['step' => '02', 'title' => 'Submit & Prioritize AI Workloads', 'desc' => 'Define your computing tasks and organize workloads based on resource requirements, processing needs, and execution priorities.', 'accent' => 'text-white'],
                        ['step' => '03', 'title' => 'Orchestrate & Allocate Resources', 'desc' => 'Coordinate workload execution and distribute available GPU resources based on computing requirements and infrastructure capacity.', 'accent' => 'text-[#c6f56f]'],
                        ['step' => '04', 'title' => 'Monitor, Analyze & Optimize', 'desc' => 'Review GPU utilization, workload performance, and resource consumption to identify opportunities for better infrastructure efficiency.', 'accent' => 'text-[#83e7ee]'],
                    ] as $flow)
                        <div class="relative rounded-2xl border border-white/12 bg-white/[0.06] p-5">
                            <span class="font-mono text-xs font-semibold {{ $flow['accent'] }}">STEP {{ $flow['step'] }}</span>
                            <h4 class="mt-2 text-lg font-medium text-white">{{ $flow['title'] }}</h4>
                            <p class="mt-1.5 text-sm leading-relaxed text-white/70">{{ $flow['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- 4 White Stat Cards with Animated Counters -->
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                <div data-reveal data-delay="0.05" class="rounded-[24px] bg-white p-7 shadow-sm">
                    <p class="text-4xl xl:text-5xl font-semibold tracking-tight text-secondary" data-counter data-target="98" data-suffix="%">98%</p>
                    <p class="mt-2 text-sm font-semibold text-secondary">Resource Visibility Target</p>
                    <p class="mt-1 text-xs text-secondary/55">Every GPU node accounted for inside one SQL registry.</p>
                </div>
                <div data-reveal data-delay="0.1" class="rounded-[24px] bg-white p-7 shadow-sm">
                    <p class="text-4xl xl:text-5xl font-semibold tracking-tight text-[#142e6e]" data-counter data-target="4.2" data-decimals="1" data-suffix="x">4.2x</p>
                    <p class="mt-2 text-sm font-semibold text-secondary">Faster Request Reviews</p>
                    <p class="mt-1 text-xs text-secondary/55">Structured approvals replace ad-hoc chat threads.</p>
                </div>
                <div data-reveal data-delay="0.15" class="rounded-[24px] bg-white p-7 shadow-sm">
                    <p class="text-4xl xl:text-5xl font-semibold tracking-tight text-secondary" data-counter data-target="100" data-suffix="%">100%</p>
                    <p class="mt-2 text-sm font-semibold text-secondary">Audit Trail Coverage</p>
                    <p class="mt-1 text-xs text-secondary/55">Assignments, updates &amp; releases chronologically logged.</p>
                </div>
                <div data-reveal data-delay="0.2" class="rounded-[24px] bg-white p-7 shadow-sm">
                    <p class="text-4xl xl:text-5xl font-semibold tracking-tight text-[#142e6e]" data-counter data-target="5" data-suffix="">5</p>
                    <p class="mt-2 text-sm font-semibold text-secondary">NVIDIA Showcase Pillars</p>
                    <p class="mt-1 text-xs text-secondary/55">Run:ai, CUDA, NIM, Triton &amp; Dynamo featured.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     SECTION 5: ARCHITECTURAL BENTO GRID
============================================================ -->
<section class="py-16 sm:py-20 lg:py-28">
    <div class="main-container space-y-12">
        <div class="max-w-[780px] space-y-3">
            <h2 data-reveal class="text-heading-2 font-medium text-secondary">
                Powering the Computing Needs Behind Tomorrow's AI Innovations
            </h2>
            <p data-reveal data-delay="0.06" class="text-base sm:text-lg text-secondary/65">
                From AI model training to large-scale computing operations, our platform supports teams that depend on GPU infrastructure.
            </p>
        </div>

        <div data-reveal class="grid grid-cols-12 gap-2 rounded-[30px] bg-background-4 p-2">
            <!-- Card 1 -->
            <div class="col-span-12 md:col-span-6 lg:col-span-3">
                <div class="flex h-full min-h-[224px] flex-col justify-between gap-4 rounded-[22px] bg-white p-6">
                    <span class="flex size-12 items-center justify-center rounded-xl bg-[#142e6e] text-white">
                        <svg class="size-6" viewBox="0 0 24 24" fill="none">
                            <rect x="4" y="4" width="16" height="7" rx="2" stroke="currentColor" stroke-width="1.8"/>
                            <rect x="4" y="13" width="16" height="7" rx="2" stroke="currentColor" stroke-width="1.8"/>
                            <circle cx="8" cy="7.5" r="1" fill="#83e7ee"/>
                            <circle cx="8" cy="16.5" r="1" fill="#c6f56f"/>
                        </svg>
                    </span>
                    <div>
                        <span class="font-mono text-[11px] font-semibold text-[#142e6e]/60">01</span>
                        <h3 class="text-heading-6 font-medium text-secondary">AI Model Training &amp; Development</h3>
                        <p class="mt-1.5 text-xs leading-relaxed text-secondary/65">Coordinate GPU resources for AI model training tasks, helping machine learning teams manage computing workloads and make better use of available infrastructure.</p>
                    </div>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="col-span-12 md:col-span-6 lg:col-span-3">
                <div class="flex h-full min-h-[224px] flex-col justify-between gap-4 rounded-[22px] bg-white p-6">
                    <span class="flex size-12 items-center justify-center rounded-xl bg-[#edf2ff] text-[#142e6e]">
                        <svg class="size-6" viewBox="0 0 24 24" fill="none">
                            <rect x="3" y="3" width="8" height="8" rx="2" stroke="currentColor" stroke-width="1.8"/>
                            <rect x="13" y="3" width="8" height="8" rx="2" stroke="currentColor" stroke-width="1.8"/>
                            <rect x="3" y="13" width="8" height="8" rx="2" stroke="currentColor" stroke-width="1.8"/>
                            <rect x="13" y="13" width="8" height="8" rx="2" stroke="currentColor" stroke-width="1.8"/>
                        </svg>
                    </span>
                    <div>
                        <span class="font-mono text-[11px] font-semibold text-[#142e6e]/60">02</span>
                        <h3 class="text-heading-6 font-medium text-secondary">Large Language Model (LLM) Workloads</h3>
                        <p class="mt-1.5 text-xs leading-relaxed text-secondary/65">Manage resource-intensive LLM training, fine-tuning, and inference workloads through organized GPU scheduling and compute allocation.</p>
                    </div>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="col-span-12 md:col-span-6 lg:col-span-3">
                <div class="flex h-full min-h-[224px] flex-col justify-between gap-4 rounded-[22px] bg-white p-6">
                    <span class="flex size-12 items-center justify-center rounded-xl bg-[#e8fbc6] text-[#285200]">
                        <svg class="size-6" viewBox="0 0 24 24" fill="none">
                            <path d="M5 7h14M5 12h10M5 17h7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                            <circle cx="18" cy="17" r="3" stroke="currentColor" stroke-width="1.8"/>
                        </svg>
                    </span>
                    <div>
                        <span class="font-mono text-[11px] font-semibold text-[#142e6e]/60">03</span>
                        <h3 class="text-heading-6 font-medium text-secondary">High-Performance Computing (HPC)</h3>
                        <p class="mt-1.5 text-xs leading-relaxed text-secondary/65">Support demanding scientific and technical computing operations by coordinating GPU workloads and distributing compute resources efficiently.</p>
                    </div>
                </div>
            </div>

            <!-- Card 4: Tall dark navy visual card (row-span-2 on lg) -->
            <div class="col-span-12 md:col-span-6 lg:col-span-3 lg:row-span-2">
                <div class="relative flex h-full min-h-[300px] lg:min-h-[456px] flex-col justify-between overflow-hidden rounded-[22px] bg-gradient-to-b from-[#0c1f4d] via-[#142e6e] to-[#20459c] p-6 text-white">
                    <div class="pointer-events-none absolute inset-0 nex-dot-grid opacity-25"></div>
                    <div class="relative z-10">
                        <span class="rounded-full bg-white/15 px-3 py-1 font-mono text-[10px] font-semibold uppercase tracking-wider text-[#83e7ee]">Rack Topology</span>
                        <h3 class="mt-3 text-xl font-medium leading-snug">Clean hardware-to-pool visibility</h3>
                    </div>
                    <!-- Stylized GPU Rack SVG -->
                    <div class="relative z-10 space-y-2.5">
                        @foreach ([
                            ['id' => 'RACK-A01', 'slots' => [1, 1, 1, 1, 1, 1, 0, 0]],
                            ['id' => 'RACK-A02', 'slots' => [1, 1, 1, 1, 0, 0, 0, 0]],
                            ['id' => 'RACK-B01', 'slots' => [1, 1, 1, 1, 1, 1, 1, 0]],
                        ] as $rack)
                            <div class="rounded-xl border border-white/15 bg-white/10 p-3 backdrop-blur-xs">
                                <div class="flex items-center justify-between text-[10px] font-mono text-white/70 mb-2">
                                    <span>{{ $rack['id'] }}</span>
                                    <span>8-GPU Node</span>
                                </div>
                                <div class="grid grid-cols-8 gap-1">
                                    @foreach ($rack['slots'] as $active)
                                        <span class="h-5 rounded {{ $active ? 'bg-[#83e7ee]' : 'bg-white/20' }}"></span>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Card 5 -->
            <div class="col-span-12 md:col-span-6 lg:col-span-3">
                <div class="flex h-full min-h-[224px] flex-col justify-between gap-4 rounded-[22px] bg-white p-6">
                    <span class="flex size-12 items-center justify-center rounded-xl bg-[#1a1a1c] text-white">
                        <svg class="size-6" viewBox="0 0 24 24" fill="none">
                            <path d="M12 8v4l3 2" stroke="#c6f56f" stroke-width="1.8" stroke-linecap="round"/>
                            <circle cx="12" cy="12" r="8" stroke="currentColor" stroke-width="1.8"/>
                        </svg>
                    </span>
                    <div>
                        <span class="font-mono text-[11px] font-semibold text-[#142e6e]/60">04</span>
                        <h3 class="text-heading-6 font-medium text-secondary">AI Inference &amp; Model Deployment</h3>
                        <p class="mt-1.5 text-xs leading-relaxed text-secondary/65">Manage GPU resources for AI inference operations, helping teams coordinate model-serving workloads and maintain visibility into compute utilization.</p>
                    </div>
                </div>
            </div>

            <!-- Card 6 -->
            <div class="col-span-12 md:col-span-6 lg:col-span-3">
                <div class="flex h-full min-h-[224px] flex-col justify-between gap-4 rounded-[22px] bg-[#edf2ff] p-6">
                    <span class="flex size-12 items-center justify-center rounded-xl bg-white text-[#142e6e]">
                        <svg class="size-6" viewBox="0 0 24 24" fill="none">
                            <circle cx="7" cy="7" r="3" stroke="currentColor" stroke-width="1.8"/>
                            <circle cx="17" cy="7" r="3" stroke="currentColor" stroke-width="1.8"/>
                            <circle cx="12" cy="17" r="3" stroke="currentColor" stroke-width="1.8"/>
                            <path d="M9.5 8.5 11 14.2M14.5 8.5 13 14.2M10 7h4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <div>
                        <span class="font-mono text-[11px] font-semibold text-[#142e6e]/70">05</span>
                        <h3 class="text-heading-6 font-medium text-secondary">Multi-GPU &amp; Distributed Computing</h3>
                        <p class="mt-1.5 text-xs leading-relaxed text-[#142e6e]/75">Organize computing tasks across multiple GPU resources to support parallel processing, distributed workloads, and demanding AI development environments.</p>
                    </div>
                </div>
            </div>

            <!-- Card 7 -->
            <div class="col-span-12 md:col-span-6 lg:col-span-3">
                <div class="flex h-full min-h-[224px] flex-col justify-between gap-4 rounded-[22px] bg-white p-6">
                    <div>
                        <span class="font-mono text-[11px] font-semibold text-[#142e6e]/60">06</span>
                        <h3 class="text-heading-6 font-medium text-secondary">Cloud &amp; Data Center Infrastructure</h3>
                        <p class="mt-1.5 text-xs leading-relaxed text-secondary/65">Improve visibility into shared GPU infrastructure by monitoring resource consumption, coordinating workloads, and identifying opportunities to optimize compute capacity.</p>
                    </div>
                    <x-btn-v3 :href="route('platform')" variant="secondary" size="sm">View Platform</x-btn-v3>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     SECTION 6: NVIDIA TECHNICAL SHOWCASE (2x2 Visual Grid)
============================================================ -->
<section class="mx-2 sm:mx-4 md:mx-5 my-8" id="nvidia-showcase">
    <div class="nex-gradient-panel overflow-hidden rounded-[28px] md:rounded-[40px] xl:rounded-[56px] py-16 sm:py-20 lg:py-28">
        <div class="main-container space-y-12">
            <!-- Section Header -->
            <div class="mx-auto max-w-[820px] text-center space-y-4">
                <span data-reveal class="badge bg-white/20 text-white uppercase">Technical Showcase · BA Section 5</span>
                <h2 data-reveal data-delay="0.06" class="text-heading-2 font-medium text-white">
                    Proposed NVIDIA Technology Stack for Accelerated AI Compute
                </h2>
                <p data-reveal data-delay="0.12" class="mx-auto max-w-[680px] text-base sm:text-lg text-white/80">
                    Illustrating modern GPU orchestration, parallel computing, and distributed inference serving layers alongside Nexvearo's PHP/Laravel &amp; SQL operational platform.
                </p>
                <div data-reveal data-delay="0.16" class="inline-flex items-center gap-2 rounded-full border border-white/25 bg-[#0c1f4d]/45 px-4 py-1.5 text-xs text-white/90">
                    <span class="size-2 rounded-full bg-[#76b900]"></span>
                    <span>Presented exclusively as a proposed technical showcase — operational MVP runs on PHP/Laravel &amp; SQL.</span>
                </div>
            </div>

            <!-- 2x2 Showcase Cards -->
            <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
                <!-- Card 1: NVIDIA Run:ai -->
                <div data-reveal class="rounded-[28px] bg-white/85 p-1.5 backdrop-blur-xs">
                    <div class="rounded-[22px] bg-white p-6 sm:p-7 h-full flex flex-col justify-between gap-6">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="rounded-full bg-[#edf2ff] px-3 py-1 text-xs font-semibold text-[#142e6e]">Orchestration Layer</span>
                            <span class="font-mono text-[11px] font-semibold text-[#2d5700] bg-[#e8fbc6] px-2.5 py-0.5 rounded-full">Showcase 01</span>
                        </div>
                        <div class="space-y-2">
                            <h3 class="text-heading-4 font-medium text-secondary">NVIDIA Run:ai</h3>
                            <p class="text-sm leading-relaxed text-secondary/65">
                                AI workload orchestration and GPU resource management—inspiring dynamic pool sharing, priority scheduling, and fractional capacity allocation concepts.
                            </p>
                        </div>
                        <!-- Visual bar chart widget -->
                        <div class="rounded-2xl bg-background-2 border border-stroke-1 p-5">
                            <div class="flex items-end justify-between gap-3 h-28">
                                @foreach ([['T1', 55], ['T2', 82], ['T3', 68], ['T4', 94], ['T5', 74], ['T6', 88]] as [$label, $h])
                                    <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end">
                                        <div class="w-full rounded-t-lg {{ $h > 85 ? 'bg-[#142e6e]' : 'bg-[#83e7ee]' }}" style="height: {{ $h }}%"></div>
                                        <span class="font-mono text-[10px] text-secondary/50">{{ $label }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 2: NVIDIA CUDA -->
                <div data-reveal data-delay="0.08" class="rounded-[28px] bg-white/85 p-1.5 backdrop-blur-xs">
                    <div class="relative overflow-hidden rounded-[22px] bg-gradient-to-b from-[#0c1f4d] to-[#1d4094] p-6 sm:p-7 h-full flex flex-col justify-between gap-6 text-white">
                        <div class="flex flex-wrap items-center justify-between gap-2 relative z-10">
                            <span class="rounded-full bg-white/15 px-3 py-1 text-xs font-semibold text-[#83e7ee]">Compute Foundation</span>
                            <span class="font-mono text-[11px] font-semibold text-[#c6f56f] bg-white/10 px-2.5 py-0.5 rounded-full">Showcase 02</span>
                        </div>
                        <div class="space-y-2 relative z-10">
                            <h3 class="text-heading-4 font-medium text-white">NVIDIA CUDA</h3>
                            <p class="text-sm leading-relaxed text-white/75">
                                GPU-accelerated parallel computing platform powering modern deep learning training, matrix execution, and high-throughput scientific workloads.
                            </p>
                        </div>
                        <!-- Concentric compute core visual -->
                        <div class="relative flex h-32 items-center justify-center overflow-hidden rounded-2xl border border-white/15 bg-white/[0.06]">
                            <div class="absolute size-48 rounded-full border border-[#83e7ee]/20"></div>
                            <div class="absolute size-36 rounded-full border border-[#83e7ee]/35"></div>
                            <div class="absolute size-24 rounded-full border border-[#c6f56f]/50"></div>
                            <div class="relative z-10 flex size-14 items-center justify-center rounded-2xl bg-[#83e7ee] text-[#0c1f4d] font-mono text-xs font-bold shadow-lg">
                                CUDA
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 3: NVIDIA NIM & Triton -->
                <div data-reveal data-delay="0.12" class="rounded-[28px] bg-white/85 p-1.5 backdrop-blur-xs">
                    <div class="rounded-[22px] bg-gradient-to-b from-[#142e6e] to-[#edf2ff] p-6 sm:p-7 h-full flex flex-col justify-between gap-6">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="rounded-full bg-white/20 px-3 py-1 text-xs font-semibold text-white">Inference &amp; Model Serving</span>
                            <span class="font-mono text-[11px] font-semibold text-[#142e6e] bg-white/85 px-2.5 py-0.5 rounded-full">Showcase 03 &amp; 04</span>
                        </div>
                        <div class="space-y-2">
                            <h3 class="text-heading-4 font-medium text-white">NVIDIA NIM &amp; Triton</h3>
                            <p class="text-sm leading-relaxed text-white/85">
                                Containerized AI inference microservices (NIM) paired with multi-framework model deployment and inference serving (Triton) for governed production endpoints.
                            </p>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div class="rounded-2xl bg-white p-4 shadow-sm">
                                <span class="inline-flex rounded-lg bg-[#e8fbc6] px-2 py-0.5 text-[10px] font-bold text-[#2d5700]">NVIDIA NIM</span>
                                <p class="mt-2 text-xs font-semibold text-secondary">Inference Microservices</p>
                                <p class="mt-1 text-[11px] text-secondary/55">Predictable API container footprints</p>
                            </div>
                            <div class="rounded-2xl bg-white p-4 shadow-sm">
                                <span class="inline-flex rounded-lg bg-[#edf2ff] px-2 py-0.5 text-[10px] font-bold text-[#142e6e]">NVIDIA Triton</span>
                                <p class="mt-2 text-xs font-semibold text-secondary">Model Serving Engine</p>
                                <p class="mt-1 text-[11px] text-secondary/55">PyTorch, TensorRT &amp; ONNX ready</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 4: NVIDIA Dynamo -->
                <div data-reveal data-delay="0.16" class="rounded-[28px] bg-white/85 p-1.5 backdrop-blur-xs">
                    <div class="rounded-[22px] bg-white p-6 sm:p-7 h-full flex flex-col justify-between gap-6">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="rounded-full bg-[#edf2ff] px-3 py-1 text-xs font-semibold text-[#142e6e]">Distributed Inference</span>
                            <span class="font-mono text-[11px] font-semibold text-[#2d5700] bg-[#e8fbc6] px-2.5 py-0.5 rounded-full">Showcase 05</span>
                        </div>
                        <div class="space-y-2">
                            <h3 class="text-heading-4 font-medium text-secondary">NVIDIA Dynamo</h3>
                            <p class="text-sm leading-relaxed text-secondary/65">
                                Framework for distributed and scalable AI inference—providing an architectural blueprint for coordinating multi-node GPU pools under peak concurrency.
                            </p>
                        </div>
                        <div class="rounded-2xl bg-background-2 border border-stroke-1 p-5 space-y-3">
                            <div class="flex items-center justify-between text-xs font-medium text-secondary">
                                <span>Multi-Node Inference Capacity Target</span>
                                <span class="font-mono font-semibold text-[#142e6e]">80% Envelope</span>
                            </div>
                            <div class="h-3 w-full overflow-hidden rounded-full bg-stroke-1">
                                <div class="h-full w-4/5 rounded-full bg-gradient-to-r from-[#142e6e] via-[#2a55b8] to-[#83e7ee]"></div>
                            </div>
                            <div class="flex items-center justify-between text-[11px] text-secondary/55">
                                <span>Disaggregated Prefill / Decode Concept</span>
                                <span>20% Headroom Reserved</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-3 pt-2">
                <x-btn-v3 :href="route('nex.x1')" variant="white">Try Nex X.1 Demo</x-btn-v3>
                <x-btn-v3 :href="route('nvidia.showcase')" variant="secondary">Inspect Full NVIDIA Showcase</x-btn-v3>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     SECTION 7: TARGET USER PERSPECTIVES CAROUSEL
============================================================ -->
<section class="py-16 sm:py-20 lg:py-24" data-carousel>
    <div class="main-container space-y-8">
        <div class="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-end">
            <div class="space-y-2 max-w-[680px]">
                <span class="badge bg-[#edf2ff] text-[#142e6e] uppercase">Testimonials</span>
                <h2 class="text-heading-2 font-medium text-secondary">Voices Behind Smarter GPU Operations and Better Compute Efficiency</h2>
                <p class="text-base text-secondary/65">Discover how AI engineers, infrastructure specialists, and technology leaders value intelligent workload orchestration, optimized resource allocation, and improved GPU infrastructure management.</p>
            </div>
            <div class="flex items-center gap-2">
                <button type="button" data-carousel-prev aria-label="Previous perspective" class="flex size-11 items-center justify-center rounded-full border border-stroke-1 bg-white text-secondary hover:bg-[#142e6e] hover:text-white hover:border-[#142e6e] transition-colors cursor-pointer">
                    <svg class="size-4" viewBox="0 0 20 20" fill="none">
                        <path d="M12.5 5 7.5 10l5 5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
                <button type="button" data-carousel-next aria-label="Next perspective" class="flex size-11 items-center justify-center rounded-full border border-stroke-1 bg-white text-secondary hover:bg-[#142e6e] hover:text-white hover:border-[#142e6e] transition-colors cursor-pointer">
                    <svg class="size-4" viewBox="0 0 20 20" fill="none">
                        <path d="M7.5 5 12.5 10l-5 5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
            </div>
        </div>

        <div class="rounded-[30px] bg-background-4 p-2">
            <div data-carousel-track class="no-scrollbar flex gap-3 overflow-x-auto scroll-smooth snap-x snap-mandatory p-0.5">
                @foreach ($perspectives as $card)
                    <article data-carousel-slide class="snap-start shrink-0 w-[86%] sm:w-[46%] lg:w-[32.4%] flex flex-col justify-between rounded-[24px] bg-white p-7 min-h-[340px]">
                        <div class="space-y-4">
                            <span class="inline-flex rounded-full bg-[#edf2ff] px-3 py-1 text-[11px] font-semibold text-[#142e6e]">{{ $card['role'] }}</span>
                            <h3 class="text-heading-5 font-medium text-secondary">{{ $card['title'] }}</h3>
                            <p class="text-[15px] leading-relaxed text-secondary/70">“{{ $card['quote'] }}”</p>
                        </div>
                        <div class="mt-8 flex items-center gap-3 rounded-full bg-[#edf2ff] p-1.5 pr-5 w-fit">
                            <span class="flex size-10 items-center justify-center rounded-full text-xs font-bold {{ $card['accent'] }}">{{ $card['initials'] }}</span>
                            <div>
                                <p class="text-xs font-semibold text-secondary">{{ $card['name'] }}</p>
                                <p class="text-[11px] text-secondary/55">{{ $card['role'] }}</p>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>

        <!-- Pagination Dots -->
        <div class="flex items-center justify-center gap-2">
            @foreach ($perspectives as $idx => $unused)
                <button type="button" data-carousel-dot aria-label="Go to slide {{ $idx + 1 }}" class="h-2 rounded-full transition-all duration-300 cursor-pointer {{ $idx === 0 ? 'w-8 bg-[#142e6e]' : 'w-2 bg-[#d7dde5]' }}"></button>
            @endforeach
        </div>
    </div>
</section>

<!-- ============================================================
     SECTION 8: GOVERNANCE & ENTERPRISE READINESS + 3 BIG COUNTERS
============================================================ -->
<section class="py-16 sm:py-20 bg-background-2 border-y border-stroke-1">
    <div class="main-container space-y-12">
        <div class="mx-auto max-w-[780px] text-center space-y-4">
            <h2 data-reveal class="text-heading-2 font-medium text-secondary">
                Structured governance &amp; enterprise readiness built in from day one
            </h2>
            <p data-reveal data-delay="0.06" class="text-base text-secondary/65">
                Every resource modification, workload approval, and allocation release stays traceable under strict role-based controls.
            </p>
        </div>

        <!-- 5 Architectural Emblem Badges -->
        <div data-reveal class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5">
            @foreach ([
                ['title' => 'RBAC Permissions', 'sub' => 'Role-Scoped Access'],
                ['title' => 'Allocation Logs', 'sub' => 'Immutable History'],
                ['title' => 'Pool Quota Policy', 'sub' => 'Team Boundaries'],
                ['title' => 'SQL Integrity', 'sub' => 'Normalized Schema'],
                ['title' => 'Global Support', 'sub' => 'US & Sri Lanka'],
            ] as $badge)
                <div class="flex flex-col items-center rounded-2xl border border-stroke-1 bg-white p-5 text-center shadow-xs">
                    <span class="flex size-11 items-center justify-center rounded-xl bg-[#edf2ff] text-[#142e6e]">
                        <svg class="size-5" viewBox="0 0 20 20" fill="none">
                            <path d="M10 2.5 16 5v4.5c0 4-2.5 6.8-6 8-3.5-1.2-6-4-6-8V5l6-2.5Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
                            <path d="m7.5 10 1.7 1.7 3.5-3.7" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <p class="mt-3 text-sm font-semibold text-secondary">{{ $badge['title'] }}</p>
                    <p class="mt-0.5 text-xs text-secondary/55">{{ $badge['sub'] }}</p>
                </div>
            @endforeach
        </div>

        <!-- 3 Big Percentage Cards -->
        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
            <div data-reveal class="rounded-[26px] border border-stroke-1 bg-white p-8">
                <p class="text-5xl xl:text-6xl font-semibold tracking-tight text-secondary" data-counter data-target="100" data-suffix="%">100%</p>
                <p class="mt-3 text-base font-medium text-secondary">Traceable Allocation History</p>
                <p class="mt-1 text-sm text-secondary/60">Full visibility into who requested, approved, ran, and released every GPU resource.</p>
            </div>
            <div data-reveal data-delay="0.08" class="rounded-[26px] border border-stroke-1 bg-[#142e6e] p-8 text-white">
                <p class="text-5xl xl:text-6xl font-semibold tracking-tight text-[#83e7ee]" data-counter data-target="64" data-suffix="%">64%</p>
                <p class="mt-3 text-base font-medium text-white">Less Idle GPU Waste (Goal)</p>
                <p class="mt-1 text-sm text-white/70">Structured release records prevent forgotten reservations from idling expensive capacity.</p>
            </div>
            <div data-reveal data-delay="0.16" class="rounded-[26px] border border-stroke-1 bg-white p-8">
                <p class="text-5xl xl:text-6xl font-semibold tracking-tight text-secondary" data-counter data-target="3" data-suffix="x">3x</p>
                <p class="mt-3 text-base font-medium text-secondary">Faster Workload Triage</p>
                <p class="mt-1 text-sm text-secondary/60">Priority tiers and standardized forms eliminate back-and-forth during intake.</p>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     SECTION 9: INTERACTIVE FAQ ACCORDION
============================================================ -->
<section class="py-16 sm:py-20 lg:py-28">
    <div class="main-container">
        <div class="grid grid-cols-12 gap-10 lg:gap-12 items-start">
            <div class="col-span-12 lg:col-span-5 lg:sticky lg:top-28 space-y-4">
                <span class="badge bg-[#edf2ff] text-[#142e6e] uppercase">FAQ</span>
                <h2 class="text-heading-2 font-medium text-secondary">Everything You Want to Know About Smarter GPU Orchestration</h2>
                <p class="text-base text-secondary/65 max-w-[440px]">
                    Explore how our platform helps you manage GPU workloads, allocate computing resources, monitor infrastructure utilization, and optimize AI computing operations through one centralized environment.
                </p>
                <div class="pt-2">
                    <x-btn-v3 :href="route('contact')" variant="stone" size="sm">Ask Our Team Directly</x-btn-v3>
                </div>
            </div>

            <div class="col-span-12 lg:col-span-7">
                <div data-accordion class="rounded-[30px] bg-background-4 p-1.5 space-y-1.5">
                    @foreach ($faqs as $idx => $faq)
                        <div class="accordion-item rounded-[24px] bg-white px-6 sm:px-7" data-state="{{ $idx === 0 ? 'true' : 'false' }}">
                            <button type="button" class="accordion-trigger flex w-full items-center justify-between gap-4 py-6 text-left cursor-pointer" aria-expanded="{{ $idx === 0 ? 'true' : 'false' }}">
                                <span class="text-base sm:text-lg font-medium text-secondary">{{ $faq['question'] }}</span>
                                <span class="accordion-arrow flex size-8 shrink-0 items-center justify-center rounded-full bg-background-4 text-secondary transition-all duration-300">
                                    <svg class="size-4" viewBox="0 0 20 20" fill="none">
                                        <path d="M5.5 7.5 10 12l4.5-4.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                            </button>
                            <div class="accordion-body">
                                <div class="accordion-body-inner">
                                    <p class="pb-6 text-sm sm:text-[15px] leading-relaxed text-secondary/70">
                                        {{ $faq['answer'] }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     SECTION 10: ARCHITECTURE BRIEFINGS & INSIGHTS
============================================================ -->
<section class="mx-2 sm:mx-4 md:mx-5">
    <div class="nex-gradient-panel overflow-hidden rounded-[28px] md:rounded-[40px] xl:rounded-[56px] py-16 sm:py-20 lg:py-24">
        <div class="main-container space-y-12">
            <div class="mx-auto max-w-[760px] text-center space-y-4">
                <span class="badge bg-white/20 text-white uppercase">Architecture Briefings</span>
                <h2 class="text-heading-2 font-medium text-white">
                    Technical guides for structured AI infrastructure
                </h2>
                <p class="text-base sm:text-lg text-white/80">
                    Explore how Nexvearo connects core Laravel/SQL operations with modern GPU orchestration concepts.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
                @foreach ($briefings as $post)
                    <article data-reveal class="group flex flex-col overflow-hidden rounded-[26px] bg-white p-2 shadow-sm">
                        <div class="relative flex h-[178px] items-center justify-center overflow-hidden rounded-[20px] bg-gradient-to-br {{ $post['accent'] }} p-6">
                            <div class="pointer-events-none absolute inset-0 nex-dot-grid opacity-30"></div>
                            @if ($post['diagram'] === 'pools')
                                <div class="relative z-10 grid grid-cols-3 gap-2 w-full max-w-[230px]">
                                    <div class="h-12 rounded-xl bg-white/20 border border-white/30"></div>
                                    <div class="h-12 rounded-xl bg-[#83e7ee]/80"></div>
                                    <div class="h-12 rounded-xl bg-white/20 border border-white/30"></div>
                                    <div class="h-12 rounded-xl bg-[#c6f56f]/85 col-span-2"></div>
                                    <div class="h-12 rounded-xl bg-white/20 border border-white/30"></div>
                                </div>
                            @elseif ($post['diagram'] === 'nvidia')
                                <div class="relative z-10 flex flex-wrap justify-center gap-1.5 max-w-[250px]">
                                    @foreach (['Run:ai', 'CUDA', 'NIM', 'Triton', 'Dynamo'] as $pill)
                                        <span class="rounded-full bg-white/15 border border-white/25 px-3 py-1 font-mono text-[11px] font-semibold text-white">{{ $pill }}</span>
                                    @endforeach
                                </div>
                            @else
                                <div class="relative z-10 space-y-2 w-full max-w-[210px]">
                                    <div class="h-3 w-full rounded-full bg-white/30"></div>
                                    <div class="h-3 w-4/5 rounded-full bg-[#83e7ee]"></div>
                                    <div class="h-3 w-3/5 rounded-full bg-[#c6f56f]"></div>
                                </div>
                            @endif
                        </div>
                        <div class="flex flex-1 flex-col justify-between p-5 space-y-5">
                            <div class="space-y-2.5">
                                <div class="flex items-center justify-between text-xs text-secondary/50">
                                    <span class="font-semibold text-[#142e6e]">{{ $post['category'] }}</span>
                                    <span>{{ $post['read_time'] }}</span>
                                </div>
                                <h3 class="text-heading-6 font-medium text-secondary group-hover:text-[#142e6e] transition-colors">
                                    {{ $post['title'] }}
                                </h3>
                                <p class="text-sm leading-relaxed text-secondary/65">{{ $post['summary'] }}</p>
                            </div>
                            <a href="{{ route($post['route']) }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#142e6e] hover:gap-2.5 transition-all">
                                Read briefing <span aria-hidden="true">→</span>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     SECTION 11: FINAL CTA
============================================================ -->
<section class="py-20 sm:py-24 lg:py-28">
    <div class="main-container text-center space-y-6">
        <span data-reveal class="badge bg-[#edf2ff] text-[#142e6e] uppercase">Get Started with Nexvearo</span>
        <h2 data-reveal data-delay="0.06" class="mx-auto max-w-[700px] text-heading-2 font-medium text-secondary">
            Ready to bring structured visibility to your GPU infrastructure?
        </h2>
        <p data-reveal data-delay="0.12" class="mx-auto max-w-[520px] text-base sm:text-lg text-secondary/65">
            Schedule a walkthrough with our San Francisco or Colombo engineering team to align Nexvearo with your compute pools.
        </p>
        <div data-reveal data-delay="0.18" class="flex flex-col items-center justify-center gap-3 pt-2 sm:flex-row sm:gap-4">
            <x-btn-v3 :href="route('contact')" variant="secondary">Request a Demo</x-btn-v3>
            <x-btn-v3 :href="route('pricing')" variant="stone">Explore Pricing</x-btn-v3>
        </div>
    </div>
</section>
@endsection
