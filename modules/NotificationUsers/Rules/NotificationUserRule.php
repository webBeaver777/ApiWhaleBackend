<?php

namespace Modules\NotificationUsers\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class NotificationUserRule implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! collect(config('notification.list'))->pluck('id')->contains($value)) {
            $fail('The :attribute not in valid range');
        }
    }
}
