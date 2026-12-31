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

it('keeps the preceding calendar period on local date boundaries', function (string $date) {
    $zone = 'America/Edmonton';
    $start = CarbonImmutable::parse($date, $zone);
    $query = new Query([], $start, $start->addDay(), $zone);

    expect($query->previous()->from->equalTo($start->subDay()))->toBeTrue()
        ->and($query->previous()->to->equalTo($start))->toBeTrue();
})->with(['2026-03-08', '2026-11-01']);

it('preserves elapsed time for intraday comparisons', function () {
    $start = CarbonImmutable::parse('2026-03-08 01:30', 'America/Edmonton');
    $query = new Query([], $start, $start->addHours(2), 'America/Edmonton');

    expect($query->previous()->from->getTimestamp())->toBe($start->getTimestamp() - 7200);
});

it('reuses cached reports when filters arrive in a different order', function () {
    $filters = ['country' => 'CA', 'page' => '/blog/*'];
    $query = Query::forPeriod(['site'], '7d', filters: $filters);

    expect($query->cacheKey('summary'))->toBe($query->withFilters(array_reverse($filters))->cacheKey('summary'))
        ->and($query->cacheKey('summary'))->not->toBe($query->withFilters(['country' => 'CA'])->cacheKey('summary'))
        ->and($query->filters)->toBe($filters);
});
