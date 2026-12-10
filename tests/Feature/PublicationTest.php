<?php

use App\Models\ReadingDay;
use Carbon\CarbonImmutable;
use Database\Seeders\DatabaseSeeder;

it('seeds 24 drafts at six in Sao Paulo without overwriting originals', function () {
    $this->seed(DatabaseSeeder::class);
    expect(ReadingDay::count())->toBe(24);
    $day = ReadingDay::where('day_number', 9)->firstOrFail();
    expect($day->published_at->format('Y-m-d H:i:s'))->toBe('2026-12-09 09:00:00');
    expect($day->status->value)->toBe('draft');
    expect($day->content_markdown)->toBeNull();
    $day->update(['title' => 'Texto original preservado', 'content_markdown' => 'Original']);
    $this->seed(DatabaseSeeder::class);
    expect($day->fresh()->title)->toBe('Texto original preservado');
    expect(ReadingDay::publiclyAvailable()->count())->toBe(0);
});

it('releases scheduled content exactly at the Sao Paulo publication time', function () {
    reading(['status' => 'scheduled']);
    $this->travelTo(CarbonImmutable::parse('2026-12-09 08:59:59', 'UTC'));
    expect(ReadingDay::publiclyAvailable()->count())->toBe(0);
    $this->travelTo(CarbonImmutable::parse('2026-12-09 09:00:00', 'UTC'));
    expect(ReadingDay::publiclyAvailable()->count())->toBe(1);
});

it('excludes nonpublic statuses and published future instants', function (string $status, ?string $time) {
    $this->travelTo(CarbonImmutable::parse('2026-12-09 09:00:00', 'UTC'));
    reading(['status' => $status, 'published_at' => $time]);
    expect(ReadingDay::publiclyAvailable()->count())->toBe(0);
})->with([['draft', '2026-12-01 09:00:00'], ['archived', '2026-12-01 09:00:00'], ['published', '2026-12-10 09:00:00'], ['scheduled', null]]);
