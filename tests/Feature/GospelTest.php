<?php

use App\Livewire\Admin\GospelEditor;
use App\Models\GospelChapter;
use App\Models\User;
use Livewire\Livewire;

beforeEach(fn () => $this->withoutVite());

it('keeps all gospel chapters accessible while meditations are private', function () {
    $this->seed();
    $this->get('/evangelho')->assertOk()->assertSee('Evangelho segundo São Lucas');
    $this->get('/evangelho/lucas-24')->assertOk()->assertSee('Lucas 24')->assertSee('Figueiredo')->assertSee('53 ');
    $this->get('/meditacoes/lucas-24')->assertNotFound();
    $this->get('/o-evangelho')->assertOk()->assertSee('Teófilo');
});

it('requires translation credits when saving bible text and preserves verse numbering', function () {
    $this->seed();
    $user = User::factory()->create();
    $user->forceFill(['is_admin' => true])->save();
    $this->actingAs($user);
    $chapter = GospelChapter::where('chapter_number', 1)->firstOrFail();
    $editor = Livewire::test(GospelEditor::class, ['gospel' => $chapter])->set('translation_name', '')->set('translation_reference', '')->set('content', "1 Texto de teste.\n2 Outro versículo de teste.");
    $editor->call('save')->assertHasErrors(['translation_name', 'translation_reference']);
    $editor->set('translation_name', 'Texto de teste')->set('translation_reference', 'Fixture própria, sem texto bíblico reproduzido')
        ->call('save')->assertHasNoErrors();
    $this->get('/evangelho/lucas-1')->assertOk()->assertSee('1 Texto de teste.')->assertSee('2 Outro versículo de teste.');
    $this->seed();
    expect($chapter->fresh()->content)->toContain('1 Texto de teste.');
});

it('blocks nonadmin access to the gospel editor', function () {
    $this->seed();
    $this->actingAs(User::factory()->create());
    Livewire::test(GospelEditor::class, ['gospel' => GospelChapter::firstOrFail()])->assertForbidden();
});
