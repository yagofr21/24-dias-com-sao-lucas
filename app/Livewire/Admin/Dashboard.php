<?php

namespace App\Livewire\Admin;

use App\Models\GospelChapter;
use App\Models\Page;
use App\Models\ReadingDay;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.admin')]
class Dashboard extends Component
{
    public function render()
    {
        Gate::authorize('administer');

        return view('livewire.admin.dashboard', [
            'days' => ReadingDay::orderBy('day_number')->get(),
            'pages' => Page::orderBy('id')->get(),
            'gospels' => GospelChapter::orderBy('chapter_number')->get(),
            'counts' => [
                'Total' => ReadingDay::count(), 'Disponíveis' => ReadingDay::publiclyAvailable()->count(),
                'Programadas' => ReadingDay::whereIn('status', ['scheduled', 'published'])->where('published_at', '>', now())->count(),
                'Rascunhos' => ReadingDay::where('status', 'draft')->count(), 'Arquivadas' => ReadingDay::where('status', 'archived')->count(),
            ],
            'next' => ReadingDay::whereIn('status', ['scheduled', 'published'])->where('published_at', '>', now())->orderBy('published_at')->first(),
            'today' => ReadingDay::publiclyAvailable()->whereDate('reading_date', now('America/Sao_Paulo')->toDateString())->first(),
        ]);
    }
}
