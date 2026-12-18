@php
    $turnstileService = app(\App\Services\TurnstileService::class);
@endphp

@if($turnstileService->isActive())
    @once
        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit" async defer></script>
    @endonce
@endif
