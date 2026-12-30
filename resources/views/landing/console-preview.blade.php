@extends('layouts.landing')

@section('title', 'Console Preview — Nexvearo Management Dashboard')
@section('meta_description', 'Preview the upcoming Nexvearo backend management console for GPU node registration, compute pools, workload requests, and allocation tracking.')

@section('content')
<section class="mx-2 mt-2 sm:mx-4 md:mx-5 mb-12">
    <div class="nex-hero-panel relative overflow-hidden rounded-[26px] md:rounded-[38px] xl:rounded-[56px] pt-[152px] sm:pt-[170px] pb-16 sm:pb-24">
        <div class="pointer-events-none absolute inset-0 nex-dot-grid opacity-30"></div>
        <div class="main-container relative z-10 grid grid-cols-1 gap-8 lg:grid-cols-12 items-center">
            <div class="lg:col-span-6 space-y-5 text-white">
                <span class="badge bg-white/15 text-[#83e7ee] uppercase">Phase 02 · Backend Dashboard</span>
                <h1 class="text-heading-1 font-medium text-white">Nexvearo Operations Console</h1>
                <p class="text-base sm:text-lg text-white/80 max-w-[540px]">
                    Our dedicated backend web application for GPU resource registration, compute pool administration, workload approval workflows, and allocation release histories is planned as Phase 02.
                </p>
                <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2 pt-2">
                    @foreach ($modules as $mod)
                        <div class="rounded-xl border border-white/15 bg-white/10 px-4 py-3 text-sm font-medium text-white">
                            • {{ $mod['tab'] }}
                        </div>
                    @endforeach
                </div>
                <div class="pt-3 flex flex-wrap gap-3">
                    <x-btn-v3 :href="route('login')" variant="white">Sign In to Console</x-btn-v3>
                    <x-btn-v3 :href="route('home')" variant="secondary">Back to Landing</x-btn-v3>
                </div>
            </div>

            <div class="lg:col-span-6">
                <div class="rounded-[28px] bg-white p-8 shadow-2xl space-y-5">
                    <div class="flex items-center justify-between border-b border-stroke-1 pb-4">
                        <x-brand-logo variant="dark" size="sm" />
                        <span class="rounded-full bg-[#fdf7bc] px-3 py-1 text-[11px] font-semibold text-[#6b5300]">Phase 02 Preview</span>
                    </div>
                    <h2 class="text-xl font-semibold text-secondary">Console Sign-In (Coming Soon)</h2>
                    <p class="text-sm text-secondary/65">Role-based authentication for Infrastructure Admins, Cloud Managers, and AI Engineers will be enabled with the Phase 02 backend release.</p>
                    <div class="space-y-3 opacity-75">
                        <div>
                            <label class="block text-xs font-medium text-secondary/70 mb-1">Work Email</label>
                            <input type="email" disabled placeholder="admin@nexvearo.com" class="w-full rounded-xl border border-stroke-1 bg-background-3 px-4 py-3 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-secondary/70 mb-1">Password</label>
                            <input type="password" disabled placeholder="••••••••••••" class="w-full rounded-xl border border-stroke-1 bg-background-3 px-4 py-3 text-sm">
                        </div>
                    </div>
                    <a href="{{ route('login') }}" class="block w-full rounded-xl bg-[#142e6e] py-3 text-center text-sm font-semibold text-white hover:bg-[#0c1f4d] transition-colors">
                        Open Live Login (/login) →
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
