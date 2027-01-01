<footer class="bg-secondary relative overflow-hidden text-white">
    <!-- Ambient navy glow -->
    <div class="pointer-events-none absolute -top-40 right-[-120px] size-[420px] rounded-full bg-[#142e6e]/35 blur-[110px]"></div>
    <div class="pointer-events-none absolute bottom-0 left-[-100px] size-[320px] rounded-full bg-[#83e7ee]/10 blur-[100px]"></div>

    <div class="main-container relative z-10">
        <!-- Upper Footer Grid -->
        <div class="grid grid-cols-12 gap-y-12 pt-16 pb-12 lg:gap-x-8 xl:pt-20">
            <!-- Brand column -->
            <div class="col-span-12 lg:col-span-4 space-y-5">
                <a href="{{ route('home') }}" class="inline-block">
                    <x-brand-logo variant="light" />
                </a>
                <p class="max-w-[330px] text-sm leading-relaxed text-white/65">
                    An intelligent GPU orchestration platform that simplifies AI workload scheduling, optimizes compute resource allocation, and improves infrastructure utilization through centralized management and monitoring.
                </p>
                <div class="inline-flex flex-wrap items-center gap-x-3 gap-y-1 rounded-xl border border-white/10 bg-white/5 px-3.5 py-2 text-xs text-white/75">
                    <span>Founded <strong class="text-white">23 November 2023</strong></span>
                    <span class="text-white/25">•</span>
                    <span>Founder: <strong class="text-white">Yathurshan Nirojan</strong></span>
                </div>
                <div class="flex items-center gap-3 pt-1">
                    <a href="https://nexvearo.com" target="_blank" rel="noopener noreferrer" class="rounded-lg border border-white/15 bg-white/5 px-3 py-1.5 text-xs font-medium text-white/80 hover:border-[#83e7ee]/60 hover:text-white transition-colors">
                        nexvearo.com
                    </a>
                    <a href="{{ route('contact') }}" class="rounded-lg border border-white/15 bg-white/5 px-3 py-1.5 text-xs font-medium text-[#83e7ee] hover:border-[#83e7ee] transition-colors">
                        Schedule Briefing
                    </a>
                </div>
            </div>

            <!-- Links columns -->
            <div class="col-span-12 grid grid-cols-2 gap-8 sm:grid-cols-3 lg:col-span-8 lg:pl-8">
                <div class="space-y-4">
                    <p class="text-base font-medium text-white">Platform</p>
                    <ul class="space-y-3">
                        <li><a href="{{ route('platform') }}" class="footer-link">Platform Overview</a></li>
                        <li><a href="{{ route('platform') }}#module-resources" class="footer-link">GPU Resource Registry</a></li>
                        <li><a href="{{ route('platform') }}#module-pools" class="footer-link">Compute Pool Management</a></li>
                        <li><a href="{{ route('platform') }}#module-workloads" class="footer-link">Workload Requests</a></li>
                        <li><a href="{{ route('platform') }}#module-allocations" class="footer-link">Allocation Tracking</a></li>
                    </ul>
                </div>
                <div class="space-y-4">
                    <p class="text-base font-medium text-white">Company &amp; Stack</p>
                    <ul class="space-y-3">
                        <li><a href="{{ route('nvidia.showcase') }}" class="footer-link">NVIDIA Technical Showcase</a></li>
                        <li><a href="{{ route('nex.x1') }}" class="footer-link">Nex X.1 Demo</a></li>
                        <li><a href="{{ route('pricing') }}" class="footer-link">Subscription Pricing</a></li>
                        <li><a href="{{ route('about') }}" class="footer-link">About Nexvearo</a></li>
                        <li><a href="{{ route('contact') }}" class="footer-link">Contact &amp; Demo</a></li>
                        <li><a href="{{ route('console.preview') }}" class="footer-link">Console Preview</a></li>
                    </ul>
                </div>
                <div class="col-span-2 sm:col-span-1 space-y-4">
                    <p class="text-base font-medium text-white">Legal &amp; Governance</p>
                    <ul class="space-y-3">
                        <li><a href="{{ route('legal.privacy') }}" class="footer-link">Privacy Policy</a></li>
                        <li><a href="{{ route('legal.terms') }}" class="footer-link">Terms of Service</a></li>
                        <li><a href="{{ route('platform') }}#mvp-scope" class="footer-link">MVP Scope Disclosure</a></li>
                        <li><a href="{{ route('nvidia.showcase') }}#architecture" class="footer-link">Technical Architecture</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Dual Corporate Headquarters Bar -->
        <div class="grid grid-cols-1 gap-4 border-y border-white/10 py-7 md:grid-cols-2">
            @foreach (config('nexvearo.offices') as $office)
                <div class="flex flex-col justify-between gap-2 rounded-2xl border border-white/10 bg-white/[0.04] p-5 sm:flex-row sm:items-center">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="rounded bg-white/15 px-1.5 py-0.5 font-mono text-[10px] font-semibold text-[#83e7ee]">{{ $office['code'] }}</span>
                            <p class="text-sm font-semibold text-white">{{ $office['legal_name'] }}</p>
                        </div>
                        <p class="mt-1.5 text-xs text-white/65">{{ $office['address'] }}</p>
                    </div>
                    <a href="tel:{{ $office['phone_href'] }}" class="shrink-0 font-mono text-xs font-medium text-[#c6f56f] hover:underline">
                        {{ $office['phone'] }}
                    </a>
                </div>
            @endforeach
        </div>

        <!-- Bottom copyright -->
        <div class="flex flex-col items-center justify-between gap-3 py-6 text-xs text-white/50 sm:flex-row">
            <p>© {{ date('Y') }} Nexvearo. All rights reserved. Operated by Nexvearo Technologies, Inc. &amp; Nexvearo Technologies (Private) Limited.</p>
            <p>NVIDIA, Run:ai, CUDA, NIM, Triton, and Dynamo are trademarks of NVIDIA Corporation — featured as a proposed technical showcase.</p>
        </div>
    </div>
</footer>
