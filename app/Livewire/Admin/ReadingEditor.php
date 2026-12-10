<?php

namespace App\Livewire\Admin;

use App\Enums\PublicationStatus;
use App\Models\ReadingDay;
use App\Support\Markdown;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('components.layouts.admin')]
class ReadingEditor extends Component
{
    use WithFileUploads;

    #[Locked]
    public ?int $readingId = null;

    #[Locked]
    public ?string $cover_image = null;

    public int $day_number = 1;

    public int $chapter_number = 1;

    public string $reading_date = '2026-12-01';

    public string $title = '';

    public string $slug = 'lucas-1';

    public string $bible_reference = 'Lucas 1';

    public string $bible_url = '';

    public string $central_verse = '';

    public string $central_verse_reference = '';

    public string $excerpt = '';

    public string $content_markdown = '';

    public string $cover_image_alt = '';

    public string $cover_image_credit = '';

    public string $status = 'draft';

    public string $published_local = '2026-12-01T06:00';

    public $markdownFile;

    public $coverFile;

    public function mount(?ReadingDay $reading = null): void
    {
        Gate::authorize('administer');
        if (! $reading?->exists) {
            return;
        }
        $this->readingId = $reading->id;
        foreach (['day_number', 'chapter_number', 'title', 'slug', 'bible_reference', 'bible_url', 'central_verse', 'central_verse_reference', 'excerpt', 'content_markdown', 'cover_image_alt', 'cover_image_credit'] as $field) {
            $this->$field = $reading->$field ?? '';
        }
        $this->cover_image = $reading->cover_image;
        $this->reading_date = $reading->reading_date->toDateString();
        $this->status = $reading->status->value;
        $this->published_local = $reading->published_at?->setTimezone('America/Sao_Paulo')->format('Y-m-d\TH:i') ?? '';
    }

    protected function rules(): array
    {
        return [
            'day_number' => ['required', 'integer', 'between:1,24', Rule::unique('reading_days')->ignore($this->readingId)],
            'chapter_number' => ['required', 'integer', 'between:1,24', Rule::unique('reading_days')->ignore($this->readingId)],
            'reading_date' => ['required', 'date_format:Y-m-d'],
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'max:255', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('reading_days')->ignore($this->readingId)],
            'bible_reference' => ['required', 'max:255'], 'bible_url' => ['nullable', 'url:http,https', 'max:2048'],
            'central_verse' => ['nullable', 'string', 'max:5000'], 'central_verse_reference' => ['nullable', 'max:255', 'required_with:central_verse'],
            'excerpt' => ['nullable', 'string', 'max:1000'],
            'content_markdown' => ['nullable', 'string', 'max:200000', 'required_if:status,scheduled,published'],
            'status' => ['required', Rule::enum(PublicationStatus::class)],
            'published_local' => ['nullable', 'date_format:Y-m-d\TH:i', 'required_if:status,scheduled,published'],
            'cover_image_alt' => [Rule::requiredIf((bool) ($this->coverFile || $this->cover_image)), 'nullable', 'max:255'],
            'cover_image_credit' => [Rule::requiredIf((bool) ($this->coverFile || $this->cover_image)), 'nullable', 'max:255'],
            'coverFile' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:max_width=4000,max_height=4000'],
        ];
    }

    public function save(): void
    {
        Gate::authorize('administer');
        $data = $this->validate();
        unset($data['coverFile'], $data['published_local']);
        $data['bible_url'] = $data['bible_url'] ?: null;
        $data['published_at'] = $this->published_local !== ''
            ? CarbonImmutable::createFromFormat('!Y-m-d\TH:i', $this->published_local, 'America/Sao_Paulo')->utc() : null;
        if ($this->coverFile) {
            $path = $this->coverFile->store('covers', config('filesystems.default'));
            abort_unless($path, 500, 'Não foi possível armazenar a capa.');
            $this->cover_image = $path;
            $this->reset('coverFile');
        }
        $data['cover_image'] = $this->cover_image;
        $reading = $this->readingId ? ReadingDay::findOrFail($this->readingId) : new ReadingDay;
        $reading->fill($data)->save();
        $this->readingId = $reading->id;
        session()->flash('notice', 'Meditação salva. A disponibilidade segue o status e o horário informados.');
    }

    public function publishNow(): void
    {
        Gate::authorize('administer');
        $this->status = 'published';
        $this->published_local = now('America/Sao_Paulo')->format('Y-m-d\TH:i');
        $this->save();
    }

    public function unpublish(): void
    {
        Gate::authorize('administer');
        $this->status = 'draft';
        $this->save();
    }

    public function importMarkdown(): void
    {
        Gate::authorize('administer');
        $this->validate(['markdownFile' => ['required', 'file', 'extensions:md,markdown', 'mimetypes:text/plain,text/markdown,text/x-markdown,application/octet-stream', 'max:195']]);
        try {
            $text = $this->markdownFile->get();
        } catch (\Throwable $error) {
            report($error);
            $this->addError('markdownFile', 'Não foi possível ler o arquivo. Envie-o novamente.');

            return;
        }
        if (! is_string($text)) {
            $this->addError('markdownFile', 'Não foi possível ler o arquivo. Envie-o novamente.');

            return;
        }
        if (! mb_check_encoding($text, 'UTF-8') || str_contains($text, "\0")) {
            $this->addError('markdownFile', 'Use um arquivo Markdown de texto UTF-8.');

            return;
        }
        $this->content_markdown = str_starts_with($text, "\xEF\xBB\xBF") ? substr($text, 3) : $text;
        $this->reset('markdownFile');
        session()->flash('notice', 'Markdown importado para o editor. Revise a prévia e salve.');
    }

    #[Computed]
    public function preview(): string
    {
        return Markdown::render($this->content_markdown);
    }

    public function render()
    {
        Gate::authorize('administer');

        return view('livewire.admin.reading-editor');
    }
}
