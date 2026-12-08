<div class="cf-turnstile" data-sitekey="{{ config('services.turnstile.site_key') }}"
     data-theme="auto" data-size="compact"></div>
@error('cf-turnstile-response')
    <div class="text-danger small mt-1">{{ $message }}</div>
@enderror   