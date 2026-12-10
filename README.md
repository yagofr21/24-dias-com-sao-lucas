# 24 Dias com São Lucas

Uma caminhada ao encontro de Cristo. Aplicação editorial católica para os 24 capítulos do Evangelho segundo São Lucas, de 1 a 24 de dezembro de 2026, com publicação às 06h00 de São Paulo e acervo permanente.

## Executar com Docker

Requisitos no computador: Docker Desktop com contêineres Linux, Compose e Git. Não é necessário instalar PHP, Composer, Node ou PostgreSQL no Windows. A imagem de ferramentas inclui PHP 8.5, Composer e Node 24; o Compose inclui PostgreSQL 17.

No PowerShell 7, dentro desta pasta:

```powershell
./scripts/setup.ps1
docker compose run --rm tools php artisan app:create-admin
```

Abra http://localhost:8000 e http://localhost:8000/admin/login. O comando de administrador solicita a senha interativamente, sem senha padrão. Use ao menos 12 caracteres, letras e números. O setup cria `.env` com um segredo aleatório de banco e gera a chave Laravel; não sobrescreve um `.env` existente. Se já existir um `.env` incompleto, preencha DB_PASSWORD antes de executar Compose.

Em Linux/macOS, copie `.env.example` para `.env`, preencha DB_PASSWORD com um segredo aleatório e execute os mesmos comandos Docker do script, na ordem: build tools, composer install, npm ci, key:generate, up -d db, migrate --seed, npm run build, storage:link, up -d app. O servidor Artisan é apenas para desenvolvimento local. O PostgreSQL não expõe porta para a rede do computador.

`vendor` usa volume Docker para evitar lentidão de compartilhamento de arquivos no Windows. Código, lockfiles e assets compilados ficam nesta pasta. `docker compose down` para os serviços; **não use `down -v` se precisar preservar o banco e os dados**.

## Uso administrativo

O seeder cria os 24 capítulos como **rascunhos sem meditações inventadas**. No painel, abra um dia, cole o texto original ou importe `.md`/`.markdown` em UTF-8, confira a prévia e salve. A importação substitui somente o texto do editor, sem salvar automaticamente. Referências bíblicas e doutrinais podem ficar no próprio Markdown.

Use títulos, subtítulos, negrito, itálico, citações, listas, links e divisores. HTML bruto e links inseguros são removidos. Imagens externas em Markdown são removidas para evitar rastreamento; capas são enviadas pelo campo próprio, com descrição acessível e crédito/licença obrigatórios. Tipos aceitos: JPEG, PNG e WebP; até 2 MB e 4000 × 4000 px. Uploads e importação usam as APIs de armazenamento Laravel/Livewire, inclusive para S3.

Status: rascunho e arquivado são privados. Programada e publicada ficam públicas somente quando `published_at <= agora`. Informações digitadas no editor usam `America/Sao_Paulo`, convertidas para UTC ao salvar. Os 24 horários iniciais são 06h00 locais, equivalentes a 09h00 UTC nas datas configuradas. Publicar agora exige texto; retirar de publicação devolve a rascunho. Não é necessário scheduler ou worker para liberar conteúdo.

O painel também permite editar a introdução ao Evangelho, informações da caminhada e a apresentação inicial. Não existe registro público de usuários. Para criar outro administrador, use novamente o comando interativo.

## Leitura e compartilhamento

A seção **O Evangelho**, em `/evangelho`, reúne os 24 capítulos para consulta independente da data das meditações. `/o-evangelho` apresenta a introdução editorial. Cada meditação publicada oferece o capítulo correspondente e a reflexão em áreas distintas. No painel, “Evangelho (texto integral)” permite inserir o texto e os créditos da tradução; a numeração dos versículos é preservada por linhas.

Os 24 capítulos completos de Lucas estão disponíveis na tradução de **António Pereira de Figueiredo**, em domínio público, adotada com autorização do usuário. São 1.151 versículos numerados, armazenados no próprio aplicativo. A fonte e a identificação da tradução aparecem em cada leitura. Consulte [docs/TEXTO-BIBLICO.md](docs/TEXTO-BIBLICO.md) para procedência e verificação. O seeder importa o corpus local, sem acesso externo e sem sobrescrever textos existentes; o comando `app:import-figueiredo` permite repetir essa importação.

A preferência pela Bíblia Pastoral da PAULUS continua registrada, mas sua edição exata e a autorização de reprodução permanecem pendentes. O texto de Figueiredo não é apresentado como se fosse da PAULUS. As meditações originais do grupo ainda precisam ser importadas.

O leitor pode ajustar a fonte, usar modo de leitura, marcar conclusão, copiar link ou texto e compartilhar no WhatsApp. Preferências e progresso individual ficam somente no navegador deste dispositivo, sem conta ou sincronização. O calendário representa o progresso cronológico da caminhada e não mede leituras pessoais. Clipboard indisponível oferece campo de cópia manual; armazenamento bloqueado produz aviso.

Para PDF, use “Imprimir / PDF” e escolha “Salvar como PDF” na impressão do navegador. A folha de impressão remove controles e preserva conteúdo e referências. A prévia externa do WhatsApp depende de o domínio e a imagem Open Graph estarem publicamente acessíveis; o aplicativo de mensagens controla seu próprio cache.

## SQLite alternativo

No `.env`, configure DB_CONNECTION=sqlite e DB_DATABASE=/app/database/database.sqlite. Crie o arquivo vazio em database/database.sqlite e execute `docker compose run --rm tools php artisan migrate --seed`. Os serviços podem continuar usando Compose; o banco db não será usado pela aplicação nessa configuração. Para voltar ao PostgreSQL, restaure DB_CONNECTION=pgsql, DB_HOST=db e DB_DATABASE=lucas. SQLite não deve ser usado em produção no Laravel Cloud.

## Testes e qualidade

```sh
docker compose run --rm tools php vendor/bin/pest
docker compose run --rm tools php vendor/bin/pint --test
docker compose run --rm tools npm run build
docker compose run --rm tools composer audit
docker compose run --rm tools npm audit
```

Pest usa SQLite em memória por padrão. Para PostgreSQL, crie um banco **exclusivo de testes** e execute:

```sh
docker compose exec db sh -c 'createdb -U "$POSTGRES_USER" lucas_test'
docker compose run --rm -e DB_CONNECTION=pgsql -e DB_DATABASE=lucas_test tools php vendor/bin/pest
```

Não aponte testes para o banco com conteúdo real. Em Linux/macOS, as aspas simples acima preservam a expansão dentro do contêiner; em PowerShell também funcionam. Se o banco já existir, pule `createdb`.

Os testes reais de navegador usam Chromium e axe-core em Docker, com outro banco isolado:

```sh
docker compose exec db sh -c 'createdb -U "$POSTGRES_USER" lucas_browser'
docker compose --profile browser up -d --force-recreate browser-app
docker compose run --rm browser
```

O serviço browser-app recria apenas `lucas_browser`. O script de fixtures recusa qualquer outro banco ou ambiente diferente de testing. A senha temporária de navegador é aleatória e fica em work/, ignorado pelo Git. Nunca use fixtures em produção. Antes de repetir toda a suíte, recrie browser-app como acima para reiniciar os dados isolados. Capturas e relatório ficam em work/. O primeiro download da imagem Playwright pode ser grande.

## Arquitetura e arquivos

| Área | Arquivos principais |
|---|---|
| Disponibilidade | app/Enums/PublicationStatus.php, app/Models/ReadingDay.php |
| Público | app/Http/Controllers/PublicController.php, resources/views/public/ |
| Administração | app/Livewire/Admin/, resources/views/livewire/admin/ |
| Markdown e URLs | app/Support/Markdown.php, app/Support/PublicUrl.php |
| Administrador | app/Console/Commands/CreateAdmin.php |
| Dados iniciais | database/migrations/, database/seeders/, database/content/ |
| Interface | resources/css/app.css, resources/js/app.js, resources/views/components/ |
| Verificação | tests/Feature/, tests/Browser/, playwright.config.js |
| Ambiente local | docker/Dockerfile, compose.yaml, scripts/setup.ps1 |

Laravel 13, Livewire 4 e Blade no mesmo monólito. Regra pública única no escopo Eloquent; sem job para mudar status. Conteúdos futuros não entram no HTML da listagem, URLs diretas, navegação, sitemap ou metadados. Canonical e sitemap usam APP_URL; mantenha essa variável no domínio HTTPS definitivo. Preferências locais usam JavaScript pequeno, sem SPA.

## Laravel Cloud

Siga [docs/DEPLOY.md](docs/DEPLOY.md). Runtime PHP 8.5, PostgreSQL anexado, sessões/cache no banco e bucket S3 compatível para uploads. O Cloud executa build e deploy próprios; o Dockerfile de ferramentas não é o servidor de produção.

Build: `composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction`, `npm ci --audit=false`, `npm run build`, `php artisan optimize`. Deploy: `php artisan migrate --force` e `php artisan db:seed --force`. O seeder é idempotente e preserva textos existentes.

Configure APP_ENV=production, APP_DEBUG=false, APP_KEY exclusiva, APP_URL HTTPS, SESSION_SECURE_COOKIE=true e FILESYSTEM_DISK=s3. Anexe o banco e bucket, confira as variáveis injetadas e configure acesso público às capas por URL do bucket. Não use disco local persistente ou storage:link no Cloud. Nenhuma credencial deve ser versionada.

## Conteúdo, design e limites

Direção editorial documentada em [DESIGN.md](DESIGN.md), contexto em [PRODUCT.md](PRODUCT.md) e padrões em [AGENTS.md](AGENTS.md). A Impeccable foi instalada a partir das instruções oficiais; os procedimentos e resultados reais estão em [docs/QUALITY.md](docs/QUALITY.md). Fontes e pintura sacra: [docs/ASSETS.md](docs/ASSETS.md).

Não foram fornecidas as 24 meditações originais nem materiais do Padre Ramon Vilaça. A introdução institucional tem referências verificáveis e não substitui esses textos. O Evangelho integral é acessado em fonte externa; sua tradução não é reproduzida nesta aplicação. A revisão editorial e pastoral das meditações cabe ao responsável antes de publicar.

Não há sincronização de progresso entre aparelhos, histórico de revisão editorial, envio automático de mensagens ou integração de IA. Possíveis evoluções: importação autenticada por API, revisão com histórico e outros ciclos de leitura. Não foram configurados conta, domínio, repositório remoto ou deploy externo do usuário.
