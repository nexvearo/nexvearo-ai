<!DOCTYPE html>
<html lang="en" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Nexvearo — AI GPU Workload Orchestration & Compute Resource Optimization')</title>
    <meta name="description" content="@yield('meta_description', 'Nexvearo is a centralized web platform for AI GPU resource registration, compute pool management, workload requests, allocation tracking, and capacity dashboards.')">
    <meta name="keywords" content="Nexvearo, AI GPU workload orchestration, compute resource optimization, GPU resource management, compute pools, NVIDIA Run:ai, CUDA, NIM, Triton, Dynamo">
    <meta name="author" content="Nexvearo Technologies">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://nexvearo.com">
    <meta property="og:title" content="@yield('title', 'Nexvearo — AI GPU Workload Orchestration Platform')">
    <meta property="og:description" content="@yield('meta_description', 'Structured GPU resource management, workload request workflows, allocation histories, and NVIDIA technical showcase.')">
    <meta property="og:site_name" content="Nexvearo">
    <meta name="theme-color" content="#142e6e">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter+Tight:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-secondary antialiased selection:bg-[#83e7ee]/40 selection:text-[#142e6e]">
    @include('partials.header')

    <main class="relative">
        @yield('content')
    </main>

    @include('partials.footer')
    @include('partials.tawk')
</body>
</html>
