@extends('layouts.landing')

@section('title', 'Contact Nexvearo — Request Demo & Global Offices')
@section('meta_description', 'Contact Nexvearo in San Francisco (+1 415-578-4931) or Colombo 04 (+94 77 002 5343) to schedule a GPU workload management demo or discuss enterprise requirements.')

@section('content')
<!-- Hero -->
<section class="mx-2 mt-2 sm:mx-4 md:mx-5">
    <div class="nex-hero-panel relative overflow-hidden rounded-[26px] md:rounded-[38px] xl:rounded-[56px] pt-[152px] sm:pt-[170px] pb-16 sm:pb-20">
        <div class="pointer-events-none absolute inset-0 nex-dot-grid opacity-30"></div>
        <div class="main-container relative z-10 text-center space-y-4 max-w-[760px]">
            <span class="badge bg-white/15 text-white uppercase">Contact &amp; Demo Requests</span>
            <h1 class="text-heading-1 font-medium text-white">Connect with the Nexvearo team</h1>
            <p class="mx-auto max-w-[580px] text-base sm:text-lg text-white/85">
                Schedule a platform walkthrough, request enterprise licensing details, or review our proposed NVIDIA technical showcase architecture.
            </p>
        </div>
    </div>
</section>

<!-- Form + Office Cards -->
<section id="contact-form" class="py-16 sm:py-20 scroll-mt-24">
    <div class="main-container grid grid-cols-1 gap-8 lg:grid-cols-12 items-start">
        <!-- Contact Form -->
        <div class="lg:col-span-7 rounded-[30px] border border-stroke-1 bg-background-2 p-7 sm:p-10">
            <h2 class="text-heading-3 font-medium text-secondary">Send an inquiry</h2>
            <p class="mt-2 text-sm text-secondary/65">Fields marked with * are required. Your submission is saved securely in our system.</p>

            @if (session('status'))
                <div role="alert" class="mt-6 rounded-2xl border border-[#76b900]/40 bg-[#e8fbc6] px-5 py-4 text-sm font-medium text-[#224200]">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div role="alert" class="mt-6 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
                    <p class="font-semibold">Please correct the highlighted fields below.</p>
                </div>
            @endif

            <form action="{{ route('contact.store') }}" method="POST" class="mt-7 space-y-5">
                @csrf
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label for="full_name" class="block text-sm font-medium text-secondary mb-1.5">Full Name *</label>
                        <input id="full_name" name="full_name" type="text" required value="{{ old('full_name') }}" placeholder="Alex Rivera" class="w-full rounded-xl border border-stroke-1 bg-white px-4 py-3 text-sm text-secondary focus:border-[#142e6e] focus:outline-none focus:ring-2 focus:ring-[#142e6e]/15">
                        @error('full_name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="work_email" class="block text-sm font-medium text-secondary mb-1.5">Work Email *</label>
                        <input id="work_email" name="work_email" type="email" required value="{{ old('work_email') }}" placeholder="alex@company.com" class="w-full rounded-xl border border-stroke-1 bg-white px-4 py-3 text-sm text-secondary focus:border-[#142e6e] focus:outline-none focus:ring-2 focus:ring-[#142e6e]/15">
                        @error('work_email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label for="company_name" class="block text-sm font-medium text-secondary mb-1.5">Company / Organization *</label>
                        <input id="company_name" name="company_name" type="text" required value="{{ old('company_name') }}" placeholder="Acme AI Labs" class="w-full rounded-xl border border-stroke-1 bg-white px-4 py-3 text-sm text-secondary focus:border-[#142e6e] focus:outline-none focus:ring-2 focus:ring-[#142e6e]/15">
                        @error('company_name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="role_title" class="block text-sm font-medium text-secondary mb-1.5">Role / Title</label>
                        <input id="role_title" name="role_title" type="text" value="{{ old('role_title') }}" placeholder="AI Infrastructure Engineer" class="w-full rounded-xl border border-stroke-1 bg-white px-4 py-3 text-sm text-secondary focus:border-[#142e6e] focus:outline-none focus:ring-2 focus:ring-[#142e6e]/15">
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
                    <div>
                        <label for="gpu_fleet_size" class="block text-sm font-medium text-secondary mb-1.5">Estimated GPU Fleet</label>
                        <select id="gpu_fleet_size" name="gpu_fleet_size" class="w-full rounded-xl border border-stroke-1 bg-white px-3.5 py-3 text-sm text-secondary focus:border-[#142e6e] focus:outline-none">
                            <option value="">Select range</option>
                            @foreach (['1–16 GPUs', '17–64 GPUs', '65–256 GPUs', '256+ GPUs'] as $size)
                                <option value="{{ $size }}" @selected(old('gpu_fleet_size') === $size)>{{ $size }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="inquiry_type" class="block text-sm font-medium text-secondary mb-1.5">Inquiry Type *</label>
                        <select id="inquiry_type" name="inquiry_type" required class="w-full rounded-xl border border-stroke-1 bg-white px-3.5 py-3 text-sm text-secondary focus:border-[#142e6e] focus:outline-none">
                            <option value="demo" @selected(old('inquiry_type', 'demo') === 'demo')>Platform Demo</option>
                            <option value="enterprise" @selected(old('inquiry_type') === 'enterprise')>Enterprise Licensing</option>
                            <option value="showcase" @selected(old('inquiry_type') === 'showcase')>NVIDIA Showcase Review</option>
                            <option value="support" @selected(old('inquiry_type') === 'support')>Technical Support</option>
                            <option value="general" @selected(old('inquiry_type') === 'general')>General Inquiry</option>
                        </select>
                    </div>
                    <div>
                        <label for="preferred_office" class="block text-sm font-medium text-secondary mb-1.5">Preferred Office *</label>
                        <select id="preferred_office" name="preferred_office" required class="w-full rounded-xl border border-stroke-1 bg-white px-3.5 py-3 text-sm text-secondary focus:border-[#142e6e] focus:outline-none">
                            <option value="global" @selected(old('preferred_office', 'global') === 'global')>Any / First Available</option>
                            <option value="usa" @selected(old('preferred_office') === 'usa')>San Francisco, USA</option>
                            <option value="sl" @selected(old('preferred_office') === 'sl')>Colombo 04, Sri Lanka</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="message" class="block text-sm font-medium text-secondary mb-1.5">How can we help? *</label>
                    <textarea id="message" name="message" rows="5" required placeholder="Tell us about your GPU clusters, compute pools, workload request workflow, or demo timeline..." class="w-full rounded-xl border border-stroke-1 bg-white px-4 py-3 text-sm text-secondary focus:border-[#142e6e] focus:outline-none focus:ring-2 focus:ring-[#142e6e]/15">{{ old('message') }}</textarea>
                    @error('message') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <x-turnstile />

                <div class="pt-1">
                    <x-btn-v3 type="submit" variant="secondary">Submit Inquiry</x-btn-v3>
                </div>
            </form>
        </div>

        <!-- Direct Offices Column -->
        <div class="lg:col-span-5 space-y-5">
            @foreach ($offices as $office)
                <div class="rounded-[28px] border border-stroke-1 bg-white p-7 shadow-sm space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="rounded-full bg-[#edf2ff] px-3 py-1 text-xs font-semibold text-[#142e6e]">{{ $office['label'] }}</span>
                        <span class="font-mono text-xs font-bold text-secondary/50">{{ $office['code'] }}</span>
                    </div>
                    <h3 class="text-xl font-semibold text-secondary">{{ $office['legal_name'] }}</h3>
                    <p class="text-sm text-secondary/75">{{ $office['address'] }}</p>
                    <a href="tel:{{ $office['phone_href'] }}" class="inline-flex items-center gap-2 rounded-xl bg-background-2 border border-stroke-1 px-4 py-2.5 font-mono text-sm font-semibold text-[#142e6e] hover:bg-[#edf2ff] transition-colors">
                        {{ $office['phone'] }}
                    </a>
                    <p class="text-xs text-secondary/50">{{ $office['hours'] }} · {{ $office['timezone'] }}</p>
                </div>
            @endforeach

            <div class="rounded-[28px] bg-[#142e6e] p-7 text-white space-y-2">
                <p class="font-mono text-xs uppercase tracking-wider text-[#83e7ee]">Response SLA</p>
                <h3 class="text-xl font-medium">Direct Engineering Response</h3>
                <p class="text-sm text-white/75">Every inquiry is routed directly to our product and infrastructure team. Expect a reply within one business day.</p>
            </div>
        </div>
    </div>
</section>
@endsection
