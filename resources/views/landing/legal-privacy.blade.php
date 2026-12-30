@extends('layouts.landing')

@section('title', 'Privacy Policy — Nexvearo')
@section('meta_description', 'Privacy Policy governing Nexvearo Technologies, Inc. and Nexvearo Technologies (Private) Limited.')

@section('content')
<section class="pt-[156px] pb-20">
    <div class="main-container max-w-[840px] space-y-8">
        <div class="space-y-3 border-b border-stroke-1 pb-8">
            <span class="badge bg-[#edf2ff] text-[#142e6e] uppercase">Legal</span>
            <h1 class="text-heading-2 font-medium text-secondary">Privacy Policy</h1>
            <p class="text-sm text-secondary/55">Effective Date: {{ $company['founded_date'] }} · Last Updated: {{ date('F j, Y') }}</p>
        </div>

        <div class="space-y-6 text-sm sm:text-base leading-relaxed text-secondary/80">
            <p>
                This Privacy Policy explains how <strong>Nexvearo</strong>, operated globally through <strong>{{ $offices['usa']['legal_name'] }}</strong> ({{ $offices['usa']['address'] }}) and <strong>{{ $offices['sl']['legal_name'] }}</strong> ({{ $offices['sl']['address'] }}), collects, uses, and safeguards information submitted via <a href="{{ $company['url'] }}" class="text-[#142e6e] underline">{{ $company['domain'] }}</a>.
            </p>
            <div>
                <h2 class="text-xl font-semibold text-secondary mb-2">1. Information We Collect</h2>
                <p>When you submit a contact or demo inquiry form, we collect your name, work email address, company name, optional role title, estimated GPU fleet size, preferred regional office, and inquiry message.</p>
            </div>
            <div>
                <h2 class="text-xl font-semibold text-secondary mb-2">2. How We Use Information</h2>
                <p>Information is used solely to respond to platform inquiries, schedule demos, evaluate subscription suitability, and maintain secure operational records. We do not sell personal contact data to third parties.</p>
            </div>
            <div>
                <h2 class="text-xl font-semibold text-secondary mb-2">3. Security &amp; Retention</h2>
                <p>Inquiry records are stored in structured relational SQL databases protected by standard application-level security controls and role-based access restrictions.</p>
            </div>
            <div>
                <h2 class="text-xl font-semibold text-secondary mb-2">4. Contact Our Privacy Team</h2>
                <p>For privacy requests, contact us at <a href="tel:{{ $offices['usa']['phone_href'] }}" class="text-[#142e6e] font-medium">{{ $offices['usa']['phone'] }}</a> (USA) or <a href="tel:{{ $offices['sl']['phone_href'] }}" class="text-[#142e6e] font-medium">{{ $offices['sl']['phone'] }}</a> (Sri Lanka), or via our <a href="{{ route('contact') }}" class="text-[#142e6e] underline">contact page</a>.</p>
            </div>
        </div>
    </div>
</section>
@endsection
