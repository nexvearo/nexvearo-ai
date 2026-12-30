@props(['theme' => 'light'])

@if (app(\App\Services\TurnstileService::class)->isEnabled())
    @once
        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    @endonce

    <div {{ $attributes->merge(['class' => 'space-y-1.5']) }}>
        <div
            class="cf-turnstile"
            data-sitekey="{{ config('services.turnstile.site_key') }}"
            data-theme="{{ $theme }}"
        ></div>
        @error('cf-turnstile-response')
            <p class="text-xs font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>
@endif
