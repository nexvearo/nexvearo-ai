<?php

namespace App\Http\Controllers;

use App\Services\NexX1Service;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NexX1Controller extends Controller
{
    public function show(NexX1Service $service): View
    {
        $sdks = [
            [
                'name' => 'NVIDIA NIM',
                'license' => 'Free Dev API',
                'layer' => 'Reasoning & Inference API',
                'color' => 'bg-[#e8fbc6] text-[#2a5400]',
                'summary' => 'OpenAI-compatible inference microservices serving Nemotron & Llama models for instant GPU planning and architecture guidance.',
                'url_label' => 'build.nvidia.com',
            ],
            [
                'name' => 'NVIDIA NeMo & Guardrails',
                'license' => 'Apache 2.0 (OSS)',
                'layer' => 'Policy Rails & RAG',
                'color' => 'bg-[#edf2ff] text-[#142e6e]',
                'summary' => 'Programmable safety rails and domain RAG workflows ensuring every Nex X.1 recommendation stays within VRAM, quota, and governance rules.',
                'url_label' => 'Open Source SDK',
            ],
            [
                'name' => 'NVIDIA Triton',
                'license' => 'BSD-3 (OSS)',
                'layer' => 'Model Serving Engine',
                'color' => 'bg-[#cdf5f8] text-[#0c4a52]',
                'summary' => 'Production multi-framework serving for PyTorch, ONNX, and TensorRT-LLM with dynamic batching and concurrent model execution.',
                'url_label' => 'Inference Server',
            ],
            [
                'name' => 'NVIDIA CUDA & TensorRT-LLM',
                'license' => 'Free Developer SDK',
                'layer' => 'Kernel & Quantization',
                'color' => 'bg-[#142e6e] text-white',
                'summary' => 'GPU-accelerated parallel kernels and FP8/INT4 quantization engines maximizing token throughput per VRAM gigabyte.',
                'url_label' => 'Compute Toolkit',
            ],
            [
                'name' => 'NVIDIA Riva',
                'license' => 'Free Developer SDK',
                'layer' => 'Voice (ASR / TTS)',
                'color' => 'bg-[#fdf7bc] text-[#6b5300]',
                'summary' => 'Low-latency speech recognition and synthesis enabling optional hands-free voice briefings for NOC and infrastructure engineers.',
                'url_label' => 'Speech AI SDK',
            ],
        ];

        $starterPrompts = [
            'Size GPUs for Llama-3 70B FP8 inference',
            'Compare H100 vs A100 for LoRA fine-tuning',
            'Design a free Triton + NeMo RAG stack',
            'Plan a 4-pool GPU architecture for 20 engineers',
        ];

        return view('landing.nex-x1', [
            'sdks' => $sdks,
            'starterPrompts' => $starterPrompts,
            'isLiveNim' => $service->isLiveNimConfigured(),
        ]);
    }

    public function chat(Request $request, NexX1Service $service): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'min:2', 'max:1200'],
            'context' => ['nullable', 'array'],
        ]);

        $result = $service->respond($validated['message'], $validated['context'] ?? null);

        return response()->json([
            'ok' => true,
            'reply' => $result['reply'],
            'meta' => $result['meta'],
        ]);
    }
}
