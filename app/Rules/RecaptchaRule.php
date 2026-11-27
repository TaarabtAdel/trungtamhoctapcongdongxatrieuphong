<?php

namespace App\Rules;

use App\Support\Recaptcha;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class RecaptchaRule implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! Recaptcha::enabled()) {
            return;
        }

        if (! Recaptcha::verify(is_string($value) ? $value : null, request()->ip())) {
            $fail('Xác minh reCAPTCHA thất bại. Vui lòng thử lại.');
        }
    }
}
