<?php

use carbon\Carbon;

test('returns true for someone aged 16', function () {
    $result = confirmAge('2010-05-10', '2026-11-26');

    expect($result)->toBeTrue();
});

public function confirmAge(string $birthDate, ?string $referenceDate = null): bool
{
    $birth = Carbon::parse($birthDate);

    $reference = Carbon::parse($referenceDate ?? now());

    $age = $birth->diffInYears($reference);

    return $age >= 16;
}