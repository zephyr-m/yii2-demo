<?php

declare(strict_types=1);

namespace common\components;

interface PhoneNormalizerInterface
{
    public function normalize(string $phone): string;
}
