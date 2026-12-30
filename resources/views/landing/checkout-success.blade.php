@extends('layouts.landing')

@section('title', 'Subscription Confirmed — Nexvearo')
@section('meta_description', 'Your Nexvearo subscription checkout is complete.')

@section('content')
<section class="mx-2 mt-2 sm:mx-4 md:mx-5 mb-12">
    <div class="nex-hero-panel relative overflow-hidden rounded-[26px] md:rounded-[38px] xl:rounded-[56px] pt-[160px] pb-20">
        <div class="pointer-events-none absolute inset-0 nex-dot-grid opacity-30"></div>
        <div class="main-container relative z-10 max-w-[680px]">
            <div class="rounded-[30px] bg-white p-8 sm:p-12 text-center shadow-2xl space-y-6">
                <span class="mx-auto flex size-16 items-center justify-center rounded-2xl bg-[#e8fbc6] text-[#2a5400]">
                    <svg class="size-8" viewBox="0 0 24 24" fill="none">
                        <path d="m5 12.5 4.5 4.5L19 7.5" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <div class="space-y-2">
                    <span class="badge bg-[#edf2ff] text-[#142e6e] uppercase">Checkout Complete</span>
                    <h1 class="text-heading-2 font-medium text-secondary">Welcome to Nexvearo</h1>
                    <p class="text-base text-secondary/70">
                        Your <strong>{{ $planName }}</strong> ({{ $billing }}) subscription has been confirmed.
                        @if ($customerEmail)
                            A receipt has been sent to <strong>{{ $customerEmail }}</strong>.
                        @endif
                    </p>
                </div>
                <div class="flex flex-col sm:flex-row items-center justify-center gap-3 pt-2">
                    <x-btn-v3 :href="route('login')" variant="secondary">Open Console Login</x-btn-v3>
                    <x-btn-v3 :href="route('home')" variant="stone">Return Home</x-btn-v3>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
