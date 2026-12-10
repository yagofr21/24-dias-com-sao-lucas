<?php

namespace App\Http\Controllers;

use App\Content\ContentRepository;
use App\Content\ReadingDay;
use Carbon\CarbonImmutable;
use Illuminate\Http\Response;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function __construct(private readonly ContentRepository $content) {}

    public function home(): View
    {
        $today = now('America/Sao_Paulo')->toDateString();
        $elapsed = CarbonImmutable::parse('2026-12-01', 'America/Sao_Paulo')
            ->diffInDays(now('America/Sao_Paulo')->startOfDay(), false);
        $todayReading = null;

        foreach ($this->content->publicReadings() as $reading) {
            if ($reading->reading_date->toDateString() === $today) {
                $todayReading = $reading;
                break;
            }
        }

        return view('public.home', [
            'today' => $todayReading,
            'progress' => min(24, max(0, (int) $elapsed + 1)),
            'days' => $this->content->readings(),
            'site' => $this->content->page('inicio'),
        ]);
    }

    public function index(): View
    {
        $available = [];

        foreach ($this->content->publicReadings() as $reading) {
            $available[$reading->day_number] = $reading;
        }

        return view('public.index', [
            'days' => $this->content->readings(),
            'available' => $available,
        ]);
    }

    public function show(string $slug): View
    {
        $reading = $this->content->reading($slug);
        abort_unless($reading instanceof ReadingDay, 404);

        $public = $this->content->publicReadings();

        return view('public.show', [
            'reading' => $reading,
            'gospel' => $this->content->gospel($reading->chapter_number),
            'previous' => $this->neighbour($public, $reading, -1),
            'next' => $this->neighbour($public, $reading, 1),
        ]);
    }

    public function gospelIndex(): View
    {
        return view('public.gospel-index', [
            'chapters' => $this->content->gospelChapters(),
            'page' => $this->content->page('o-evangelho'),
        ]);
    }

    public function gospelShow(int $chapter): View
    {
        abort_unless($chapter >= 1 && $chapter <= 24, 404);
        $gospel = $this->content->gospel($chapter);
        abort_unless($gospel !== null, 404);

        return view('public.gospel-show', [
            'gospel' => $gospel,
            'previous' => $chapter > 1 ? $this->content->gospel($chapter - 1) : null,
            'next' => $chapter < 24 ? $this->content->gospel($chapter + 1) : null,
            'meditation' => $this->content->readingForChapter($chapter),
        ]);
    }

    public function page(string $slug): View
    {
        abort_unless(in_array($slug, ['o-evangelho', 'sobre-a-caminhada'], true), 404);
        $page = $this->content->page($slug);
        abort_unless($page !== null, 404);

        return view('public.page', ['page' => $page]);
    }

    public function sitemap(): Response
    {
        return response()->view('public.sitemap', [
            'readings' => $this->content->publicReadings(),
            'gospels' => $this->content->gospelChapters(),
        ])->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    /**
     * @param  array<int, ReadingDay>  $readings
     */
    private function neighbour(array $readings, ReadingDay $current, int $direction): ?ReadingDay
    {
        $index = array_search($current, $readings, true);

        if ($index === false) {
            return null;
        }

        return $readings[$index + $direction] ?? null;
    }
}
