@extends('layouts.landing')

@section('title', 'Terms of Service — Nexvearo')
@section('meta_description', 'Terms of Service for Nexvearo Technologies, Inc. and Nexvearo Technologies (Private) Limited.')

@section('content')
<section class="pt-[156px] pb-20">
    <div class="main-container max-w-[840px] space-y-8">
        <div class="space-y-3 border-b border-stroke-1 pb-8">
            <span class="badge bg-[#edf2ff] text-[#142e6e] uppercase">Legal</span>
            <h1 class="text-heading-2 font-medium text-secondary">Terms of Service</h1>
            <p class="text-sm text-secondary/55">Effective Date: {{ $company['founded_date'] }} · Last Updated: {{ date('F j, Y') }}</p>
        </div>

        <div class="space-y-6 text-sm sm:text-base leading-relaxed text-secondary/80">
            <p>
                These Terms govern your access to <strong>{{ $company['domain'] }}</strong>, operated by <strong>{{ $offices['usa']['legal_name'] }}</strong> ({{ $offices['usa']['address'] }}) and <strong>{{ $offices['sl']['legal_name'] }}</strong> ({{ $offices['sl']['address'] }}).
            </p>
            <div>
                <h2 class="text-xl font-semibold text-secondary mb-2">1. Platform Scope &amp; Technical Showcase</h2>
                <p>Nexvearo’s initial MVP web application manages GPU resource records, compute pools, workload requests, allocation histories, and reporting using PHP/Laravel and SQL. References to NVIDIA Run:ai, NVIDIA CUDA, NVIDIA NIM, NVIDIA Triton, and NVIDIA Dynamo are presented strictly as a proposed technical showcase and conceptual architecture illustration.</p>
            </div>
            <div>
                <h2 class="text-xl font-semibold text-secondary mb-2">2. Trademarks</h2>
                <p>NVIDIA, Run:ai, CUDA, NIM, Triton, and Dynamo are trademarks or registered trademarks of NVIDIA Corporation. Nexvearo makes no claim of ownership or formal endorsement regarding third-party trademarks.</p>
            </div>
            <div>
                <h2 class="text-xl font-semibold text-secondary mb-2">3. Acceptable Use</h2>
                <p>You agree to provide accurate inquiry details and refrain from attempting unauthorized access to Nexvearo systems, databases, or administrative dashboards.</p>
            </div>
            <div>
                <h2 class="text-xl font-semibold text-secondary mb-2">4. Contact</h2>
                <p>Questions regarding these Terms may be directed to our <a href="{{ route('contact') }}" class="text-[#142e6e] underline">global offices</a> in San Francisco ({{ $offices['usa']['phone'] }}) or Colombo 04 ({{ $offices['sl']['phone'] }}).</p>
            </div>
        </div>
    </div>
</section>
@endsection
