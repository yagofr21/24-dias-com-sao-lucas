<?php

namespace App\Livewire\Admin;

use App\Models\Page;
use App\Support\Markdown;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('components.layouts.admin')]
class PageEditor extends Component
{
    #[Locked]
    public int $pageId;

    public string $title = '';

    public string $subtitle = '';

    public string $content_markdown = '';

    public function mount(Page $page): void
    {
        Gate::authorize('administer');
        $this->pageId = $page->id;
        $this->title = $page->title;
        $this->subtitle = $page->subtitle ?? '';
        $this->content_markdown = $page->content_markdown;
    }

    public function save(): void
    {
        Gate::authorize('administer');
        Page::findOrFail($this->pageId)->update($this->validate([
            'title' => ['required', 'max:255'], 'subtitle' => ['nullable', 'max:255'], 'content_markdown' => ['required', 'max:200000'],
        ]));
        session()->flash('notice', 'Página salva.');
    }

    #[Computed]
    public function preview(): string
    {
        return Markdown::render($this->content_markdown);
    }

    public function render()
    {
        Gate::authorize('administer');

        return view('livewire.admin.page-editor');
    }
}
