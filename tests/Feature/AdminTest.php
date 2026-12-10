<?php

use App\Livewire\Admin\Login;
use App\Livewire\Admin\PageEditor;
use App\Livewire\Admin\ReadingEditor;
use App\Models\Page;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;

beforeEach(fn () => $this->withoutVite());

function adminUser(): User
{
    $user = User::factory()->create();
    $user->forceFill(['is_admin' => true])->save();

    return $user;
}

it('protects administration and has no public registration', function () {
    $this->get('/admin')->assertRedirect('/admin/login');
    $this->get('/register')->assertNotFound();
    $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
});

it('authenticates only admins and limits failed login attempts', function () {
    $admin = adminUser();
    $admin->forceFill(['password' => Hash::make('uma-senha-de-teste-123')])->save();
    Livewire::test(Login::class)->set('email', $admin->email)->set('password', 'uma-senha-de-teste-123')->call('login')->assertRedirect('/admin');
    $this->assertAuthenticatedAs($admin);
    auth()->logout();
    for ($i = 0; $i < 6; $i++) {
        Livewire::test(Login::class)->set('email', 'ausente@example.test')->set('password', 'incorreta')->call('login')->assertHasErrors('email');
    }
    Livewire::test(Login::class)->set('email', 'ausente@example.test')->set('password', 'incorreta')->call('login')->assertSee('Muitas tentativas');
});

it('saves an original meditation and converts the local schedule to UTC', function () {
    $this->actingAs(adminUser());
    $day = reading(['status' => 'draft']);
    Livewire::test(ReadingEditor::class, ['reading' => $day])
        ->set('title', 'Original revisado')->set('content_markdown', '## Oração\nTexto original do grupo.')
        ->set('status', 'scheduled')->set('published_local', '2026-12-10T06:00')
        ->call('save')->assertHasNoErrors();
    expect($day->fresh()->title)->toBe('Original revisado');
    expect($day->fresh()->published_at->format('Y-m-d H:i:s'))->toBe('2026-12-10 09:00:00');
});

it('creates a missing chapter and validates invalid editorial input', function () {
    $this->actingAs(adminUser());
    Livewire::test(ReadingEditor::class)->set('day_number', 1)->set('chapter_number', 1)
        ->set('reading_date', '2026-12-01')->set('slug', 'lucas-1')->set('title', 'Original')
        ->set('bible_reference', 'Lucas 1')->set('bible_url', '')
        ->set('published_local', '2026-12-01T06:00')->call('save')->assertHasNoErrors();
    $this->assertDatabaseHas('reading_days', ['slug' => 'lucas-1', 'status' => 'draft', 'bible_url' => null]);
    Livewire::test(ReadingEditor::class)->set('day_number', 25)->set('bible_url', 'javascript:alert(1)')->call('save')
        ->assertHasErrors(['day_number', 'bible_url']);
});

it('requires content and publication date to release and can withdraw immediately', function () {
    $this->actingAs(adminUser());
    $day = reading(['status' => 'draft', 'content_markdown' => null]);
    Livewire::test(ReadingEditor::class, ['reading' => $day])->call('publishNow')->assertHasErrors('content_markdown');
    Livewire::test(ReadingEditor::class, ['reading' => $day])->set('content_markdown', 'Original')->call('publishNow')->assertHasNoErrors();
    expect($day->fresh()->status->value)->toBe('published');
    Livewire::test(ReadingEditor::class, ['reading' => $day])->call('unpublish')->assertHasNoErrors();
    expect($day->fresh()->status->value)->toBe('draft');
});

it('imports markdown as text and rejects non-markdown uploads', function () {
    $this->actingAs(adminUser());
    $day = reading();
    Livewire::test(ReadingEditor::class, ['reading' => $day])
        ->set('markdownFile', UploadedFile::fake()->createWithContent('original.md', "## Importado\nOração original."))
        ->call('importMarkdown')->assertSet('content_markdown', "## Importado\nOração original.");
    Livewire::test(ReadingEditor::class, ['reading' => $day])
        ->set('markdownFile', UploadedFile::fake()->createWithContent('arquivo.php', '<?php echo 1;'))
        ->call('importMarkdown')->assertHasErrors('markdownFile');
});

it('denies direct component access and rechecks authorization on a hydrated action', function () {
    $day = reading();
    $regular = User::factory()->create();
    $this->actingAs($regular);
    Livewire::test(ReadingEditor::class, ['reading' => $day])->assertForbidden();
    $admin = adminUser();
    $this->actingAs($admin);
    $component = Livewire::test(ReadingEditor::class, ['reading' => $day]);
    $admin->forceFill(['is_admin' => false])->save();
    $component->call('save')->assertForbidden();
    expect($day->fresh()->title)->toBe('Caminhar com Cristo');
});

it('edits institutional pages through the protected markdown editor', function () {
    $this->actingAs(adminUser());
    $page = Page::create(['slug' => 'sobre-a-caminhada', 'title' => 'Sobre', 'content_markdown' => 'Original']);
    Livewire::test(PageEditor::class, ['page' => $page])->set('content_markdown', '## Nossa caminhada')->call('save')->assertHasNoErrors();
    expect($page->fresh()->content_markdown)->toBe('## Nossa caminhada');
});
