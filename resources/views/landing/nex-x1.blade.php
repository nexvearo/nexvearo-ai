@extends('layouts.landing')

@section('title', 'Nex X.1 — AI GPU Workload & Inference Copilot | Nexvearo Demo Solution')
@section('meta_description', 'Meet Nex X.1, Nexvearo’s standalone interactive AI GPU Workload & Inference Copilot demo showcasing free & open-source NVIDIA SDKs: NIM, NeMo Guardrails, Triton, CUDA/TensorRT-LLM, and Riva.')

@section('content')
<!-- ============================================================
     HERO: Nex X.1 Standalone Product Showcase
============================================================ -->
<section class="mx-2 mt-2 sm:mx-4 md:mx-5">
    <div class="nex-hero-panel relative overflow-hidden rounded-[26px] md:rounded-[38px] xl:rounded-[56px] pt-[152px] sm:pt-[170px] pb-16 sm:pb-20">
        <div class="pointer-events-none absolute inset-0 nex-dot-grid opacity-30"></div>
        <div class="main-container relative z-10 text-center space-y-5 max-w-[880px]">
            <div class="flex flex-wrap items-center justify-center gap-2">
                <span class="badge bg-white/15 text-white uppercase">Demo Solution</span>
                <span class="badge bg-[#c6f56f] text-[#1a1a1c] uppercase font-semibold">Free NVIDIA SDKs</span>
            </div>
            <h1 class="text-heading-1 font-medium text-white">
                Nex X.1 — AI GPU Workload &amp; Inference Copilot
            </h1>
            <p class="mx-auto max-w-[680px] text-base sm:text-lg text-white/85">
                A dedicated, standalone product demo from Nexvearo demonstrating how free &amp; open-source NVIDIA SDKs—<strong>NIM</strong>, <strong>NeMo Guardrails</strong>, <strong>Triton</strong>, <strong>CUDA / TensorRT-LLM</strong>, and <strong>Riva</strong>—combine into a governed AI infrastructure copilot.
            </p>
            <div class="pt-3 flex flex-col items-center justify-center gap-3 sm:flex-row sm:gap-4">
                <x-btn-v3 href="#nex-x1-playground" variant="white">Launch Interactive Demo</x-btn-v3>
                <x-btn-v3 href="#nex-x1-sdks" variant="secondary">Explore Free SDK Stack</x-btn-v3>
            </div>
            <p class="pt-2 text-xs text-white/70">
                Standalone public showcase — separate from the Nexvearo Laravel &amp; SQL operations console.
            </p>
        </div>
    </div>
</section>

<!-- ============================================================
     INTERACTIVE PLAYGROUND: Nex X.1 Copilot + GPU Workload Sizer
============================================================ -->
<section id="nex-x1-playground" class="py-16 sm:py-20 lg:py-24 scroll-mt-24">
    <div class="main-container space-y-10">
        <div class="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-end">
            <div class="space-y-2 max-w-[640px]">
                <span class="badge bg-[#edf2ff] text-[#142e6e] uppercase">Interactive Showcase</span>
                <h2 class="text-heading-2 font-medium text-secondary">Try Nex X.1 live in your browser</h2>
                <p class="text-secondary/65">Ask architecture questions, compare GPU nodes, or push a custom model sizing plan directly from the VRAM calculator into the copilot.</p>
            </div>
            <span class="inline-flex items-center gap-2 rounded-full border border-stroke-1 bg-background-2 px-4 py-1.5 text-xs font-semibold text-[#142e6e]">
                <span class="size-2 rounded-full {{ $isLiveNim ? 'bg-[#76b900]' : 'bg-[#142e6e]' }}"></span>
                {{ $isLiveNim ? 'Live NVIDIA NIM API Active' : 'Interactive Architecture Engine Ready' }}
            </span>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 items-start">
            <!-- Left 7 Cols: Nex X.1 Chat Console -->
            <div class="lg:col-span-7" data-nex-x1-chat data-endpoint="{{ route('nex.x1.chat') }}">
                <div class="overflow-hidden rounded-[28px] border border-stroke-1 bg-white shadow-[0_24px_60px_-28px_rgba(20,46,110,0.25)]">
                    <!-- Console Header -->
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-stroke-1 bg-[#142e6e] px-5 py-4 text-white">
                        <div class="flex items-center gap-3">
                            <span class="flex size-9 items-center justify-center rounded-xl bg-white/15 font-mono text-xs font-bold text-[#83e7ee]">X.1</span>
                            <div>
                                <p class="text-sm font-semibold leading-none">Nex X.1 Copilot</p>
                                <p class="mt-1 text-[11px] text-white/70">NeMo Guardrails Enabled · GPU &amp; Inference Specialist</p>
                            </div>
                        </div>
                        <div class="flex flex-wrap gap-1.5">
                            @foreach (['NIM', 'NeMo', 'Triton', 'CUDA'] as $chip)
                                <span class="rounded-full bg-white/15 px-2.5 py-0.5 font-mono text-[10px] font-semibold text-[#c6f56f]">{{ $chip }}</span>
                            @endforeach
                        </div>
                    </div>

                    <!-- Starter Prompt Chips -->
                    <div class="border-b border-stroke-1 bg-background-2 px-4 py-3 flex flex-wrap gap-2">
                        @foreach ($starterPrompts as $prompt)
                            <button
                                type="button"
                                data-nex-x1-prompt="{{ $prompt }}"
                                class="rounded-full border border-stroke-1 bg-white px-3 py-1.5 text-xs font-medium text-secondary/80 hover:border-[#142e6e] hover:text-[#142e6e] transition-colors cursor-pointer"
                            >
                                {{ $prompt }}
                            </button>
                        @endforeach
                    </div>

                    <!-- Conversation Thread -->
                    <div data-nex-x1-messages class="h-[360px] overflow-y-auto p-5 space-y-4 bg-white">
                        <div class="rounded-2xl border border-stroke-1 bg-background-2 p-4 space-y-2.5 max-w-[92%]">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="text-xs font-semibold text-[#142e6e]">Nex X.1</span>
                                <span class="rounded-full bg-[#e8fbc6] px-2.5 py-0.5 text-[10px] font-semibold text-[#2a5400]">NeMo Guardrails: Active</span>
                            </div>
                            <p class="text-sm leading-relaxed text-secondary/85">
                                Welcome to <strong>Nex X.1</strong>. I can help you size GPU nodes (H100 SXM5, A100 80GB, L40S 48GB), plan compute pools, or design a zero-licensing inference stack using free NVIDIA SDKs. Click a starter prompt above or send a message below.
                            </p>
                            <div class="flex flex-wrap gap-1.5 pt-1">
                                <span class="rounded bg-white border border-stroke-1 px-2 py-0.5 font-mono text-[10px] text-secondary/60">NVIDIA NIM</span>
                                <span class="rounded bg-white border border-stroke-1 px-2 py-0.5 font-mono text-[10px] text-secondary/60">NeMo Guardrails</span>
                                <span class="rounded bg-white border border-stroke-1 px-2 py-0.5 font-mono text-[10px] text-secondary/60">Triton</span>
                            </div>
                        </div>
                    </div>

                    <!-- Input Form -->
                    <form data-nex-x1-form class="border-t border-stroke-1 bg-background-2 p-3.5 flex items-center gap-2.5">
                        <input
                            type="text"
                            data-nex-x1-input
                            required
                            maxlength="1200"
                            placeholder="Ask Nex X.1 about VRAM sizing, H100 vs A100, Triton, NeMo, Riva..."
                            class="flex-1 rounded-xl border border-stroke-1 bg-white px-4 py-3 text-sm text-secondary focus:border-[#142e6e] focus:outline-none focus:ring-2 focus:ring-[#142e6e]/15"
                        >
                        <button
                            type="submit"
                            data-nex-x1-send
                            class="shrink-0 rounded-xl bg-[#142e6e] px-5 py-3 text-sm font-semibold text-white hover:bg-[#0c1f4d] transition-colors cursor-pointer disabled:opacity-60"
                        >
                            Send
                        </button>
                    </form>
                </div>
            </div>

            <!-- Right 5 Cols: Interactive GPU Workload Sizer -->
            <div class="lg:col-span-5" data-nex-x1-sizer>
                <div class="rounded-[28px] border border-stroke-1 bg-background-2 p-6 space-y-5">
                    <div class="flex items-center justify-between border-b border-stroke-1 pb-4">
                        <div>
                            <h3 class="text-lg font-semibold text-secondary">GPU Workload Sizer</h3>
                            <p class="text-xs text-secondary/55">Instant VRAM &amp; node envelope estimator</p>
                        </div>
                        <span class="rounded-full bg-[#edf2ff] px-3 py-1 font-mono text-[11px] font-semibold text-[#142e6e]">CUDA Calc</span>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label for="sizer-model" class="block text-xs font-semibold uppercase tracking-wider text-secondary/60 mb-1.5">Model Size (Parameters)</label>
                            <select id="sizer-model" data-sizer-model class="w-full rounded-xl border border-stroke-1 bg-white px-4 py-2.5 text-sm font-medium text-secondary focus:border-[#142e6e] focus:outline-none">
                                <option value="8">8B (Llama-3 / Mistral class)</option>
                                <option value="13">13B (Code / Domain Instruct)</option>
                                <option value="32">32B (Mid-size Reasoning)</option>
                                <option value="70" selected>70B (Enterprise LLM)</option>
                                <option value="405">405B (Frontier Foundation Model)</option>
                            </select>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label for="sizer-quant" class="block text-xs font-semibold uppercase tracking-wider text-secondary/60 mb-1.5">Precision / Quant</label>
                                <select id="sizer-quant" data-sizer-quant class="w-full rounded-xl border border-stroke-1 bg-white px-3.5 py-2.5 text-sm font-medium text-secondary focus:border-[#142e6e] focus:outline-none">
                                    <option value="fp16">FP16 / BF16</option>
                                    <option value="fp8" selected>FP8 (TensorRT-LLM)</option>
                                    <option value="int4">INT4 (AWQ / GPTQ)</option>
                                </select>
                            </div>
                            <div>
                                <label for="sizer-mode" class="block text-xs font-semibold uppercase tracking-wider text-secondary/60 mb-1.5">Workload Mode</label>
                                <select id="sizer-mode" data-sizer-mode class="w-full rounded-xl border border-stroke-1 bg-white px-3.5 py-2.5 text-sm font-medium text-secondary focus:border-[#142e6e] focus:outline-none">
                                    <option value="inference" selected>Inference</option>
                                    <option value="lora">LoRA Fine-Tune</option>
                                    <option value="training">Full Training</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Live Output Card -->
                    <div class="rounded-2xl bg-[#142e6e] p-5 text-white space-y-4">
                        <div class="flex items-end justify-between">
                            <div>
                                <p class="text-[11px] font-medium uppercase tracking-wider text-[#83e7ee]">Estimated VRAM</p>
                                <p class="text-3xl font-semibold mt-0.5"><span data-sizer-vram>88</span> GB</p>
                            </div>
                            <span class="rounded-full bg-white/15 px-3 py-1 font-mono text-[11px] text-[#c6f56f]" data-sizer-overhead>+25% KV Cache</span>
                        </div>
                        <div class="border-t border-white/15 pt-3 space-y-1.5 text-xs">
                            <p class="flex justify-between">
                                <span class="text-white/70">Recommended Node</span>
                                <strong class="font-mono text-white" data-sizer-gpu>2× NVIDIA H100 SXM5</strong>
                            </p>
                            <p class="flex justify-between">
                                <span class="text-white/70">Free SDK Stack</span>
                                <strong class="text-[#83e7ee]" data-sizer-sdks>NIM · TensorRT-LLM · Triton</strong>
                            </p>
                        </div>
                    </div>

                    <button
                        type="button"
                        data-sizer-send
                        class="w-full rounded-xl bg-secondary py-3 text-sm font-semibold text-white hover:bg-[#142e6e] transition-colors cursor-pointer"
                    >
                        Send Sizing Plan to Nex X.1 →
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     FREE & OPEN-SOURCE NVIDIA SDK STACK
============================================================ -->
<section id="nex-x1-sdks" class="mx-2 sm:mx-4 md:mx-5 my-6 scroll-mt-24">
    <div class="nex-gradient-panel overflow-hidden rounded-[28px] md:rounded-[40px] xl:rounded-[56px] py-16 sm:py-20 lg:py-24">
        <div class="main-container space-y-12">
            <div class="mx-auto max-w-[760px] text-center space-y-3">
                <span class="badge bg-white/20 text-white uppercase">Zero Proprietary Licensing</span>
                <h2 class="text-heading-2 font-medium text-white">Built on 5 Free &amp; Open-Source NVIDIA SDKs</h2>
                <p class="text-base sm:text-lg text-white/80">
                    Every component powering the Nex X.1 blueprint can be prototyped and evaluated using free NVIDIA developer SDKs and open-source licenses.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($sdks as $sdk)
                    <article class="flex flex-col justify-between rounded-[24px] bg-white p-6 shadow-sm space-y-5">
                        <div class="space-y-3">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="rounded-full px-3 py-1 text-[11px] font-semibold {{ $sdk['color'] }}">{{ $sdk['license'] }}</span>
                                <span class="font-mono text-[10px] font-medium text-secondary/50">{{ $sdk['url_label'] }}</span>
                            </div>
                            <h3 class="text-heading-5 font-medium text-secondary">{{ $sdk['name'] }}</h3>
                            <p class="text-xs font-semibold uppercase tracking-wider text-[#142e6e]/80">{{ $sdk['layer'] }}</p>
                            <p class="text-sm leading-relaxed text-secondary/70">{{ $sdk['summary'] }}</p>
                        </div>
                    </article>
                @endforeach

                <article class="flex flex-col justify-between rounded-[24px] bg-[#0c1f4d] p-6 text-white space-y-5">
                    <div class="space-y-3">
                        <span class="badge bg-white/15 text-[#83e7ee] uppercase">Optional Live Key</span>
                        <h3 class="text-heading-5 font-medium text-white">Plug in a Free NIM API Key Anytime</h3>
                        <p class="text-sm leading-relaxed text-white/75">
                            Set <code class="rounded bg-white/15 px-1.5 py-0.5 font-mono text-xs text-[#c6f56f]">NVIDIA_NIM_API_KEY</code> in <code class="rounded bg-white/15 px-1.5 py-0.5 font-mono text-xs">.env</code> and Nex X.1 seamlessly switches from the deterministic architecture engine to live NVIDIA NIM inference.
                        </p>
                    </div>
                    <a href="{{ route('contact') }}" class="text-sm font-semibold text-[#c6f56f] hover:underline">
                        Request guided SDK walkthrough →
                    </a>
                </article>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     4-STEP PIPELINE
============================================================ -->
<section class="py-16 sm:py-20">
    <div class="main-container space-y-10">
        <div class="max-w-[700px] space-y-2">
            <span class="badge bg-[#edf2ff] text-[#142e6e] uppercase">Execution Pipeline</span>
            <h2 class="text-heading-2 font-medium text-secondary">How Nex X.1 processes every request</h2>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([
                ['01', 'Prompt / Voice Input', 'Engineers enter natural-language queries or optional voice commands via NVIDIA Riva ASR.'],
                ['02', 'Policy Guardrails', 'NVIDIA NeMo Guardrails verifies topic scope, safety policies, and hardware quota context.'],
                ['03', 'Quantized Inference', 'NVIDIA NIM & TensorRT-LLM generate concise GPU sizing and architecture guidance.'],
                ['04', 'Governed Serving', 'NVIDIA Triton & CUDA orchestrate concurrent serving with predictable batching.'],
            ] as [$num, $title, $desc])
                <div class="rounded-[24px] border border-stroke-1 bg-background-2 p-6 space-y-2.5">
                    <span class="font-mono text-xs font-bold text-[#142e6e]">STEP {{ $num }}</span>
                    <h3 class="text-lg font-semibold text-secondary">{{ $title }}</h3>
                    <p class="text-sm leading-relaxed text-secondary/70">{{ $desc }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ============================================================
     SEPARATION NOTICE & DUAL CTA
============================================================ -->
<section class="pb-20 sm:pb-24">
    <div class="main-container">
        <div class="rounded-[32px] border border-stroke-1 bg-background-2 p-8 sm:p-12 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            <div class="space-y-2 max-w-[650px]">
                <span class="badge bg-[#142e6e] text-white uppercase">Standalone Demo Solution</span>
                <h2 class="text-heading-3 font-medium text-secondary">Want Nex X.1 tailored to your private AI infrastructure?</h2>
                <p class="text-sm sm:text-base text-secondary/70">
                    Nex X.1 operates separately from Nexvearo’s PHP/Laravel &amp; SQL resource management console. Talk to our San Francisco or Colombo team to deploy a custom GPU copilot inside your own environment.
                </p>
            </div>
            <div class="flex flex-wrap gap-3 shrink-0">
                <x-btn-v3 :href="route('contact')" variant="secondary">Book Architecture Call</x-btn-v3>
                <x-btn-v3 :href="route('login')" variant="stone">Open Ops Console</x-btn-v3>
            </div>
        </div>
    </div>
</section>
@endsection
