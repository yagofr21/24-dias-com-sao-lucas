<?php

namespace App\Livewire\Admin;

use App\Models\GospelChapter;
use App\Support\Markdown;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('components.layouts.admin')]
class GospelEditor extends Component
{
    #[Locked]
    public ?int $gospelId = null;

    public int $chapter_number = 1;

    public string $reference = 'Lucas 1';

    public string $translation_name = '';

    public string $translation_reference = '';

    public string $content = '';

    public function mount(GospelChapter $gospel): void
    {
        Gate::authorize('administer');
        $this->gospelId = $gospel->id;
        $this->chapter_number = $gospel->chapter_number;
        $this->reference = $gospel->reference;
        $this->translation_name = $gospel->translation_name ?? '';
        $this->translation_reference = $gospel->translation_reference ?? '';
        $this->content = $gospel->content ?? '';
    }

    protected function rules(): array
    {
        return [
            'reference' => ['required', 'string', 'max:255'],
            'translation_name' => ['nullable', 'required_with:content', 'string', 'max:255'],
            'translation_reference' => ['nullable', 'required_with:content', 'string', 'max:255'],
            'content' => ['nullable', 'string', 'max:500000'],
        ];
    }

    public function save(): void
    {
        Gate::authorize('administer');
        $data = $this->validate();
        $chapter = GospelChapter::findOrFail($this->gospelId);
        $chapter->fill($data)->save();
        session()->flash('notice', 'Capítulo do Evangelho salvo. O texto só deve ser importado quando houver autorização/licença confirmada.');
    }

    #[Computed]
    public function preview(): string
    {
        return Markdown::render($this->content);
    }

    public function render()
    {
        Gate::authorize('administer');

        return view('livewire.admin.gospel-editor');
    }
}
