@extends('layouts.landing')

@section('title', 'Platform Overview — Nexvearo GPU Resource & Workload Management')
@section('meta_description', 'Explore Nexvearo’s 5 core platform modules: GPU resource management, compute pools, workload requests, allocation tracking, utilization dashboards, and transparent MVP scope.')

@section('content')
<!-- Page Hero -->
<section class="mx-2 mt-2 sm:mx-4 md:mx-5">
    <div class="nex-hero-panel relative overflow-hidden rounded-[26px] md:rounded-[38px] xl:rounded-[56px] pt-[152px] sm:pt-[170px] pb-16 sm:pb-20">
        <div class="pointer-events-none absolute inset-0 nex-dot-grid opacity-30"></div>
        <div class="main-container relative z-10 text-center space-y-5 max-w-[820px]">
            <span class="badge bg-white/15 text-white uppercase">Platform Architecture · BA Sections 2 – 4</span>
            <h1 class="text-heading-1 font-medium text-white">Structured GPU Compute Management, Built on Laravel &amp; SQL</h1>
            <p class="mx-auto max-w-[660px] text-base sm:text-lg text-white/85">
                Every resource, compute pool, workload request, and allocation history lives inside a clean relational schema—delivering immediate visibility with role-based governance.
            </p>
            <div class="pt-2 flex flex-wrap items-center justify-center gap-3">
                <x-btn-v3 :href="route('contact')" variant="white">Request Platform Demo</x-btn-v3>
                <x-btn-v3 :href="route('nvidia.showcase')" variant="secondary">View NVIDIA Showcase</x-btn-v3>
            </div>
        </div>
    </div>
</section>

<!-- Detailed 5 Modules Breakdown -->
<section class="py-16 sm:py-20 lg:py-24">
    <div class="main-container space-y-8">
        @foreach ($modules as $mod)
            <article id="module-{{ $mod['id'] }}" data-reveal class="scroll-mt-28 rounded-[30px] border border-stroke-1 bg-background-2 p-7 sm:p-10 grid grid-cols-12 gap-8 items-center">
                <div class="col-span-12 lg:col-span-7 space-y-4">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <span class="badge bg-[#142e6e] text-white">{{ $mod['badge'] }}</span>
                        <span class="rounded-full bg-white border border-stroke-1 px-3 py-1 font-mono text-xs font-medium text-[#142e6e]">SQL: {{ $mod['sql_table'] }}</span>
                    </div>
                    <h2 class="text-heading-3 font-medium text-secondary">{{ $mod['heading'] }}</h2>
                    <p class="text-base leading-relaxed text-secondary/70">{{ $mod['summary'] }}</p>
                    <ul class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
                        @foreach ($mod['features'] as $feature)
                            <li class="flex items-start gap-2.5 rounded-2xl bg-white border border-stroke-1 p-3.5 text-sm text-secondary/85">
                                <span class="mt-0.5 flex size-5 shrink-0 items-center justify-center rounded-full bg-[#edf2ff] text-[#142e6e]">
                                    <svg class="size-3" viewBox="0 0 16 16" fill="none">
                                        <path d="M3.5 8.5 6.5 11.5 12.5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                                <span>{{ $feature }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="col-span-12 lg:col-span-5">
                    <div class="rounded-[24px] bg-white border border-stroke-1 p-6 shadow-sm space-y-4">
                        <div class="flex items-center justify-between border-b border-stroke-1 pb-4">
                            <span class="text-xs font-semibold uppercase tracking-wider text-secondary/50">{{ $mod['tab'] }} Snapshot</span>
                            <span class="font-mono text-xs font-semibold text-[#2d5700] bg-[#e8fbc6] px-2.5 py-0.5 rounded-full">MVP Included</span>
                        </div>
                        <p class="text-3xl font-semibold text-[#142e6e]">{{ $mod['metric_value'] }}</p>
                        <p class="text-xs text-secondary/55">{{ $mod['metric_label'] }} (illustrative sample)</p>
                        <div class="rounded-xl bg-background-3 p-4 font-mono text-xs text-secondary/80 space-y-1.5">
                            <p class="text-[#142e6e] font-semibold">TABLE `{{ $mod['sql_table'] }}`</p>
                            @if ($mod['id'] === 'resources')
                                <p>• hostname, gpu_model, gpu_count</p>
                                <p>• vram_gb, compute_pool_id, status</p>
                            @elseif ($mod['id'] === 'pools')
                                <p>• pool_name, environment, department</p>
                                <p>• capacity_limit, owner_user_id</p>
                            @elseif ($mod['id'] === 'workloads')
                                <p>• project_name, owner_id, priority</p>
                                <p>• gpu_required, approval_status</p>
                            @elseif ($mod['id'] === 'allocations')
                                <p>• workload_id, gpu_node_id, assigned_at</p>
                                <p>• execution_status, released_at</p>
                            @else
                                <p>• actor_id, entity_type, action_type</p>
                                <p>• summary_payload, created_at</p>
                            @endif
                        </div>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</section>

<!-- Transparent MVP Scope vs Future Roadmap Table (BA Section 4.1) -->
<section id="mvp-scope" class="mx-2 sm:mx-4 md:mx-5 my-8 scroll-mt-24">
    <div class="nex-gradient-panel rounded-[28px] md:rounded-[40px] xl:rounded-[56px] py-16 sm:py-20">
        <div class="main-container space-y-10">
            <div class="max-w-[740px] space-y-3">
                <span class="badge bg-white/20 text-white uppercase">Scope Transparency · BA Section 4.1</span>
                <h2 class="text-heading-2 font-medium text-white">Initial MVP Scope vs. Future Enterprise Roadmap</h2>
                <p class="text-base text-white/80">
                    Nexvearo establishes clean operational discipline first. Direct cluster automation is intentionally separated from the initial 7-working-day MVP foundation.
                </p>
            </div>

            <div class="overflow-hidden rounded-[26px] bg-white shadow-xl">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[640px] text-left text-sm">
                        <thead class="bg-background-3 text-xs uppercase tracking-wider text-secondary/60">
                            <tr>
                                <th class="px-6 py-4 font-semibold">Capability Area</th>
                                <th class="px-6 py-4 font-semibold">Initial MVP (Laravel + SQL)</th>
                                <th class="px-6 py-4 font-semibold">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stroke-1">
                            @foreach ([
                                ['GPU Resource Registration', 'Node inventory, hardware specs, capacity & availability statuses', 'Included', 'bg-[#e8fbc6] text-[#2a5400]'],
                                ['Compute Pool Management', 'Organize hardware by cluster, environment, or department', 'Included', 'bg-[#e8fbc6] text-[#2a5400]'],
                                ['Workload Request Workflows', 'Project details, resource requirements, owners, priorities & approvals', 'Included', 'bg-[#e8fbc6] text-[#2a5400]'],
                                ['Allocation & Release Tracking', 'Assignments, execution/completion tracking & historical records', 'Included', 'bg-[#e8fbc6] text-[#2a5400]'],
                                ['Dashboards, Reports & RBAC', 'Registered vs. allocated summaries, roles, permissions & activity logs', 'Included', 'bg-[#e8fbc6] text-[#2a5400]'],
                                ['Automated Kubernetes Scheduling', 'Direct pod placement & automated cluster orchestration hooks', 'Excluded from MVP', 'bg-background-3 text-secondary/65'],
                                ['Live GPU Telemetry Streaming', 'Real-time DCGM / hardware sensor ingestion pipelines', 'Excluded from MVP', 'bg-background-3 text-secondary/65'],
                                ['Direct Cluster Provisioning', 'Automated bare-metal/cloud node provisioning & teardown', 'Excluded from MVP', 'bg-background-3 text-secondary/65'],
                            ] as [$area, $desc, $status, $cls])
                                <tr>
                                    <td class="px-6 py-4 font-semibold text-secondary">{{ $area }}</td>
                                    <td class="px-6 py-4 text-secondary/70">{{ $desc }}</td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $cls }}">{{ $status }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Bottom CTA -->
<section class="py-16 sm:py-20 text-center">
    <div class="main-container space-y-5">
        <h2 class="text-heading-2 font-medium text-secondary">See Nexvearo mapped to your cluster workflow</h2>
        <p class="mx-auto max-w-[520px] text-secondary/65">Book a consultation with our engineering team to review the database schema, RBAC roles, and deployment timeline.</p>
        <div class="flex justify-center gap-3 pt-2">
            <x-btn-v3 :href="route('contact')" variant="secondary">Schedule Demo</x-btn-v3>
            <x-btn-v3 :href="route('console.preview')" variant="stone">Preview Console</x-btn-v3>
        </div>
    </div>
</section>
@endsection
