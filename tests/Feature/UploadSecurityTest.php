<?php

use App\Livewire\Admin\ReadingEditor;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

beforeEach(function () {
    $this->withoutVite();
    $user = User::factory()->create();
    $user->forceFill(['is_admin' => true])->save();
    $this->actingAs($user);
});

it('rejects svg uploads and requires accessible image attribution', function () {
    $day = reading();
    Livewire::test(ReadingEditor::class, ['reading' => $day])
        ->set('coverFile', UploadedFile::fake()->createWithContent('script.svg', '<svg xmlns="http://www.w3.org/2000/svg" onload="alert(1)"></svg>'))
        ->call('save')->assertHasErrors(['coverFile', 'cover_image_alt', 'cover_image_credit']);
});

it('stores a valid credited cover through the configured disk', function () {
    Storage::fake('public');
    config(['filesystems.default' => 'public']);
    $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+jr1sAAAAASUVORK5CYII=');
    $day = reading();
    Livewire::test(ReadingEditor::class, ['reading' => $day])
        ->set('coverFile', UploadedFile::fake()->createWithContent('capa.png', $png))
        ->set('cover_image_alt', 'Capa de teste')->set('cover_image_credit', 'Arquivo próprio para teste')
        ->call('save')->assertHasNoErrors();
    Storage::disk('public')->assertExists($day->fresh()->cover_image);
});

it('renders reactive preview without executable markup', function () {
    $day = reading();
    Livewire::test(ReadingEditor::class, ['reading' => $day])
        ->set('content_markdown', "<script>window.exploit=1</script>\n\n## Texto seguro\n\n[clique](javascript:alert(1))")
        ->assertSeeHtml('<h2>Texto seguro</h2>')
        ->assertDontSeeHtml('<script>window.exploit=1</script>');
});
