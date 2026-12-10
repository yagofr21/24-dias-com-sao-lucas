<?php

use App\Livewire\Admin\ReadingEditor;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\Livewire;

it('imports through the upload storage API when there is no local real path', function () {
    $this->withoutVite();
    $user = User::factory()->create();
    $user->forceFill(['is_admin' => true])->save();
    $this->actingAs($user);
    Storage::fake('remote-import');
    $text = "## Importação remota\n\nTexto original de teste.";
    $name = TemporaryUploadedFile::generateHashNameWithOriginalNameEmbedded(UploadedFile::fake()->createWithContent('original.md', $text));
    Storage::disk('remote-import')->put('livewire-tmp/'.$name, $text);
    $file = new class($name, 'remote-import') extends TemporaryUploadedFile
    {
        public function getRealPath(): string
        {
            return '/nao-existe-no-disco-local/arquivo-remoto.md';
        }
    };
    $editor = Livewire::test(ReadingEditor::class, ['reading' => reading()])->instance();
    $editor->markdownFile = $file;
    $editor->importMarkdown();
    expect($editor->content_markdown)->toBe($text);
});
