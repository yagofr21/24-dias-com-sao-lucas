<?php

use App\Models\GospelChapter;
use App\Models\ReadingDay;
use App\Models\User;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Artisan;

require __DIR__.'/../../vendor/autoload.php';
$app = require __DIR__.'/../../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();
if (! $app->environment('testing') || config('database.connections.pgsql.database') !== 'lucas_browser') {
    fwrite(STDERR, "Fixtures permitidas apenas em testing no banco lucas_browser.\n");
    exit(1);
}
Artisan::call('migrate:fresh', ['--force' => true, '--seed' => true]);
$password = bin2hex(random_bytes(24));
$user = new User;
$user->forceFill(['name' => 'Administrador de teste', 'email' => 'browser@example.test', 'password' => $password, 'is_admin' => true])->save();
if (! is_dir(base_path('work'))) {
    mkdir(base_path('work'), 0700, true);
}
file_put_contents(base_path('work/browser-credentials.json'), json_encode(['email' => $user->email, 'password' => $password]));
ReadingDay::where('day_number', 9)->update([
    'title' => 'Demonstração de teste — Caminhar com Cristo',
    'excerpt' => 'Conteúdo exclusivo de teste visual; não é uma meditação original do grupo.',
    'content_markdown' => "## Conteúdo de demonstração\n\nEste texto existe somente no banco isolado de testes. As meditações originais serão importadas pelo administrador.\n\n## Convite à leitura\n\nLeia Lucas 9 em sua Bíblia e reserve um momento de silêncio.\n\n## Aplicação à vida cotidiana\n\nEste parágrafo permite verificar o conforto da leitura, a largura da coluna e as preferências locais.\n\n## Oração final\n\nEspaço de teste de formatação.\n\n## Referências\n\nLucas 9",
    'status' => 'published', 'published_at' => now()->subDay(),
]);
ReadingDay::where('day_number', 10)->update(['title' => 'Conteúdo futuro confidencial de teste', 'content_markdown' => 'Não deve vazar', 'status' => 'scheduled', 'published_at' => now()->addDay()]);
GospelChapter::where('chapter_number', 9)->update(['reference' => 'Lucas 9', 'translation_name' => null, 'translation_reference' => null, 'content' => null]);
GospelChapter::where('chapter_number', 24)->update(['translation_name' => null, 'translation_reference' => null, 'content' => null]);
echo "Fixtures criadas no banco isolado de navegador.\n";
