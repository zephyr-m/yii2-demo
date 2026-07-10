<?php

declare(strict_types=1);

namespace common\components;

final class PhoneNormalizer implements PhoneNormalizerInterface
{
    public function normalize(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone) ?? '';

        if (strlen($digits) === 11 && $digits[0] === '8') {
            $digits = '7' . substr($digits, 1);
        }

        if (strlen($digits) === 10) {
            $digits = '7' . $digits;
        }

        return $digits === '' ? '' : '+' . $digits;
    }
}
