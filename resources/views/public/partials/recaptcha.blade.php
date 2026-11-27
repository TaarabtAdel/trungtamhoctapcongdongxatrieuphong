@php
  $siteKey = \App\Support\Recaptcha::siteKey($setting ?? null);
@endphp
@if($siteKey)
  <div class="field" style="margin-top:1rem">
    <div class="g-recaptcha" data-sitekey="{{ $siteKey }}"></div>
    @error('g-recaptcha-response')
      <div class="alert-err" style="margin-top:.5rem">{{ $message }}</div>
    @enderror
  </div>
  @once
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
  @endonce
@endif
