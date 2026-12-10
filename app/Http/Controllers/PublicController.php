<?php

namespace App\Http\Controllers;

use App\Models\GospelChapter;
use App\Models\Page;
use App\Models\ReadingDay;
use Carbon\CarbonImmutable;
use Illuminate\Http\Response;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(): View
    {
        $today = now('America/Sao_Paulo')->toDateString();
        $elapsed = CarbonImmutable::parse('2026-12-01', 'America/Sao_Paulo')->diffInDays(now('America/Sao_Paulo')->startOfDay(), false);

        return view('public.home', [
            'today' => ReadingDay::publiclyAvailable()->whereDate('reading_date', $today)->first(),
            'progress' => min(24, max(0, (int) $elapsed + 1)),
            'days' => ReadingDay::orderBy('day_number')->get(['day_number', 'reading_date']),
            'site' => Page::where('slug', 'inicio')->first(),
        ]);
    }

    public function index(): View
    {
        return view('public.index', [
            'days' => ReadingDay::orderBy('day_number')->get(['id', 'day_number', 'chapter_number', 'reading_date']),
            'available' => ReadingDay::publiclyAvailable()->get()->keyBy('id'),
        ]);
    }

    public function show(string $slug): View
    {
        $reading = ReadingDay::publiclyAvailable()->where('slug', $slug)->firstOrFail();
        $gospel = GospelChapter::where('chapter_number', $reading->chapter_number)->first();

        return view('public.show', [
            'reading' => $reading,
            'gospel' => $gospel,
            'previous' => ReadingDay::publiclyAvailable()->where('day_number', '<', $reading->day_number)->orderByDesc('day_number')->first(),
            'next' => ReadingDay::publiclyAvailable()->where('day_number', '>', $reading->day_number)->orderBy('day_number')->first(),
        ]);
    }

    public function gospelIndex(): View
    {
        return view('public.gospel-index', [
            'chapters' => GospelChapter::orderBy('chapter_number')->get(),
            'page' => Page::where('slug', 'o-evangelho')->first(),
        ]);
    }

    public function gospelShow(int $chapter): View
    {
        abort_unless($chapter >= 1 && $chapter <= 24, 404);
        $gospel = GospelChapter::where('chapter_number', $chapter)->firstOrFail();

        return view('public.gospel-show', [
            'gospel' => $gospel,
            'previous' => GospelChapter::where('chapter_number', $chapter - 1)->first(),
            'next' => GospelChapter::where('chapter_number', $chapter + 1)->first(),
            'meditation' => ReadingDay::publiclyAvailable()->where('chapter_number', $chapter)->first(),
        ]);
    }

    public function page(string $slug): View
    {
        abort_unless(in_array($slug, ['o-evangelho', 'sobre-a-caminhada']), 404);

        return view('public.page', ['page' => Page::where('slug', $slug)->firstOrFail()]);
    }

    public function sitemap(): Response
    {
        return response()->view('public.sitemap', [
            'readings' => ReadingDay::publiclyAvailable()->orderBy('day_number')->get(['slug', 'updated_at']),
            'gospels' => GospelChapter::orderBy('chapter_number')->get(['chapter_number', 'updated_at']),
        ])->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
