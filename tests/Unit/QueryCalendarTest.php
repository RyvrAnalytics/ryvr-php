<?php

use App\Analytics\Query;
use Carbon\CarbonImmutable;

it('counts a repeated reporting hour once and skips a missing hour', function () {
    $zone = 'America/Edmonton';
    $hours = function (string $date) use ($zone) {
        $start = CarbonImmutable::parse($date, $zone);

        return (new Query([], $start, $start->addDay(), $zone))->buckets('hour');
    };

    $fall = $hours('2026-11-01');
    expect($fall)->toHaveCount(24)
        ->and(array_slice($fall, 1, 2))->toBe(['2026-11-01 01:00', '2026-11-01 02:00'])
        ->and($hours('2026-03-08'))->toHaveCount(23);
});
