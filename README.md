# 24 Dias com São Lucas

Uma caminhada ao encontro de Cristo. Aplicação editorial católica para os 24 capítulos do Evangelho segundo São Lucas, de 1 a 24 de dezembro de 2026, com acervo permanente.

O site é **estático**: não usa banco de dados, painel administrativo, login, uploads ou seeder. Todo o conteúdo editorial fica versionado em `resources/content/` e é renderizado pelo Blade em HTML. Um novo texto entra por commit e deploy.

## Executar com Docker

Requisitos no computador: Docker Desktop com contêineres Linux, Compose e Git. Não é necessário instalar PHP, Composer ou Node no Windows. A imagem de ferramentas inclui PHP 8.5, Composer e Node 24.

No PowerShell 7, dentro desta pasta:

```powershell
./scripts/setup.ps1
```

Abra http://localhost:8000. O setup copia `.env.example` para `.env` quando necessário, gera a chave Laravel, instala dependências, compila os assets e inicia o servidor. Não sobrescreve um `.env` existente.

Em Linux/macOS, copie `.env.example` para `.env` e execute os mesmos comandos Docker do script, na ordem: build tools, composer install, npm ci, key:generate, npm run build, up -d app.

`vendor` usa volume Docker para evitar lentidão de compartilhamento de arquivos no Windows. Código, lockfiles e assets compilados ficam nesta pasta. `docker compose down` para os serviços.

## Conteúdo editorial

| Conteúdo | Arquivo |
|---|---|
| Calendário, títulos, metadados e disponibilidade dos 24 dias | `resources/content/readings.php` |
| Texto de cada meditação publicada | `resources/content/meditations/lucas-{dia}.md` |
| Texto integral de Lucas (Figueiredo) | `resources/content/figueiredo-lucas.json` |
| Metadados das páginas institucionais | `resources/content/pages.php` |
| Textos de início, O Evangelho e Sobre a caminhada | `resources/content/pages/*.md` |

Cada dia nasce como `draft`, sem meditação inventada. Para publicar um texto original revisado:

1. Crie `resources/content/meditations/lucas-{dia}.md` com o texto em Markdown.
2. Acrescente os metadados do dia em `$published` no início de `resources/content/readings.php`.
3. Defina `status` como `published` (imediato) ou `scheduled` (a partir de `published_at`).
4. Informe `published_at` em UTC. O horário editorial é 06h00 de `America/Sao_Paulo`.
5. Atualize `updated_at` e faça commit/deploy.

A disponibilidade é calculada em `App\Content\ReadingDay::isPubliclyAvailable()`: rascunhos e datas futuras nunca chegam ao HTML, às URLs diretas, à navegação, ao sitemap ou aos metadados. O calendário dos 24 dias é sempre exibido, mas dias sem meditação publicada apontam para o capítulo do Evangelho.

Use títulos, subtítulos, negrito, itálico, citações, listas, links e divisores. HTML bruto e links inseguros são removidos por `App\Support\Markdown`; imagens externas em Markdown também são removidas para evitar rastreamento.

## Leitura e compartilhamento

A seção **O Evangelho**, em `/evangelho`, reúne os 24 capítulos para consulta independente da data das meditações. `/o-evangelho` apresenta a introdução editorial. Cada meditação publicada oferece o capítulo correspondente e a reflexão em áreas distintas. A numeração dos versículos é preservada por linhas.

Os 24 capítulos completos de Lucas estão disponíveis na tradução de **António Pereira de Figueiredo**, em domínio público, adotada com autorização do usuário. São 1.151 versículos numerados, armazenados no próprio aplicativo. A fonte e a identificação da tradução aparecem em cada leitura. Consulte [docs/TEXTO-BIBLICO.md](docs/TEXTO-BIBLICO.md) para procedência e verificação.

A preferência pela Bíblia Pastoral da PAULUS continua registrada, mas sua edição exata e a autorização de reprodução permanecem pendentes. O texto de Figueiredo não é apresentado como se fosse da PAULUS. As meditações originais do grupo ainda precisam ser fornecidas e revisadas.

O leitor pode ajustar a fonte, usar modo de leitura, marcar conclusão, copiar link ou texto e compartilhar no WhatsApp. Preferências e progresso individual ficam somente no navegador deste dispositivo, sem conta ou sincronização. O calendário representa o progresso cronológico da caminhada e não mede leituras pessoais. Clipboard indisponível oferece campo de cópia manual; armazenamento bloqueado produz aviso.

Para PDF, use “Imprimir / PDF” e escolha “Salvar como PDF” na impressão do navegador. A folha de impressão remove controles e preserva conteúdo e referências. A prévia externa do WhatsApp depende de o domínio e a imagem Open Graph estarem publicamente acessíveis; o aplicativo de mensagens controla seu próprio cache.

## Testes e qualidade

```sh
docker compose run --rm tools php vendor/bin/pest
docker compose run --rm tools php vendor/bin/pint --test
docker compose run --rm tools npm run build
docker compose run --rm tools composer audit
docker compose run --rm tools npm audit
```

Os testes de navegador usam Chromium e axe-core em Docker:

```sh
docker compose --profile browser up -d --force-recreate browser-app
docker compose run --rm browser
```

O serviço `browser-app` sobe a aplicação com `APP_ENV=testing`, sem banco. Capturas e relatório ficam em `work/`. O primeiro download da imagem Playwright pode ser grande.

## Arquitetura e arquivos

| Área | Arquivos principais |
|---|---|
| Conteúdo | app/Content/, resources/content/ |
| Disponibilidade e Markdown | app/Content/ReadingDay.php, app/Support/Markdown.php |
| Público | app/Http/Controllers/PublicController.php, resources/views/public/ |
| SEO e URLs | app/Support/PublicUrl.php, resources/views/public/sitemap.blade.php |
| Interface | resources/css/app.css, resources/js/app.js, resources/views/components/ |
| Verificação | tests/Feature/, tests/Browser/, playwright.config.js |
| Ambiente local | docker/Dockerfile, compose.yaml, scripts/setup.ps1 |

Laravel 13 e Blade no mesmo monólito, sem SPA, banco ou autenticação. A leitura do conteúdo é centralizada em `App\Content\ContentRepository`, que valida o corpus bíblico e carrega as páginas. Canonical e sitemap usam `APP_URL`; mantenha essa variável no domínio HTTPS definitivo. Preferências locais usam JavaScript pequeno.

## Laravel Cloud

Siga [docs/DEPLOY.md](docs/DEPLOY.md). Runtime PHP 8.5; não é necessário anexar PostgreSQL nem bucket. Sessões em cookie, cache em arquivo e nenhum upload persistente.

Build: `composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction`, `npm ci --audit=false`, `npm run build`, `php artisan optimize`. Não há migrations, seeders nem comandos de banco no deploy.

Configure `APP_ENV=production`, `APP_DEBUG=false`, `APP_KEY` exclusiva, `APP_URL` HTTPS, `SESSION_DRIVER=cookie`, `SESSION_SECURE_COOKIE=true` e `CACHE_STORE=file`. Nenhuma credencial deve ser versionada.

## Conteúdo, design e limites

Direção editorial documentada em [DESIGN.md](DESIGN.md), contexto em [PRODUCT.md](PRODUCT.md) e padrões em [AGENTS.md](AGENTS.md). Os procedimentos e resultados reais estão em [docs/QUALITY.md](docs/QUALITY.md). Fontes e pintura sacra: [docs/ASSETS.md](docs/ASSETS.md).

Não foram fornecidas as 24 meditações originais nem materiais do Padre Ramon Vilaça. A introdução institucional tem referências verificáveis e não substitui esses textos. A revisão editorial e pastoral das meditações cabe ao responsável antes de publicar.

Não há sincronização de progresso entre aparelhos, histórico de revisão editorial, envio automático de mensagens ou integração de IA. Publicar conteúdo exige alterar os arquivos versionados e fazer novo deploy.
