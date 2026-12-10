# Deploy no Laravel Cloud

Este projeto usa Docker apenas para ferramentas locais e testes. No Laravel Cloud, selecione o runtime PHP 8.5; o Dockerfile de desenvolvimento não é o servidor de produção. Publique a raiz desta aplicação em um repositório Git privado ou público e conecte a branch desejada ao ambiente Cloud.

A aplicação é estática do ponto de vista de dados: não abre conexão com banco, não executa migrations, não usa seeder e não possui painel, login ou uploads. O conteúdo editorial é versionado em `resources/content/` e entra no HTML durante o deploy.

## Infraestrutura

1. Não é necessário anexar PostgreSQL, Redis, filas ou scheduler.
2. Não é necessário anexar bucket S3: não há upload de capas nem arquivos enviados por usuários.
3. Use `SESSION_DRIVER=cookie` e `CACHE_STORE=file`. O filesystem do Cloud é efêmero, mas o cache é descartável e as sessões não guardam dados editoriais.
4. As imagens públicas ficam em `public/images/` e são servidas junto com os assets compilados.

## Variáveis

Configure no gerenciador de segredos do Cloud:

```sh
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:...
APP_URL=https://seu-dominio-real
APP_LOCALE=pt_BR
APP_FALLBACK_LOCALE=pt_BR
SESSION_DRIVER=cookie
SESSION_SECURE_COOKIE=true
SESSION_HTTP_ONLY=true
SESSION_SAME_SITE=lax
CACHE_STORE=file
QUEUE_CONNECTION=sync
FILESYSTEM_DISK=local
```

Gere a chave com `docker compose run --rm tools php artisan key:generate --show` e copie-a para o Cloud, sem versionar. Remova variáveis `DB_*` e `AWS_*` herdadas de configurações antigas: nada na aplicação as utiliza.

## Build

```sh
composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction
npm ci --audit=false
npm run build
php artisan optimize
```

As dependências de desenvolvimento Node são necessárias para compilar o Vite; não use `npm ci --omit=dev` antes do build.

## Deploy commands

Não há comandos obrigatórios. Se o painel do Cloud exigir uma etapa, use apenas:

```sh
php artisan optimize
```

Não execute `php artisan migrate`, `db:seed`, `storage:link` nem `migrate:fresh`: o projeto não possui migrations, seeders ou uploads persistentes.

## Conteúdo no primeiro deploy

O site já publica:

- a home, a lista dos 24 dias, `/evangelho` e `/o-evangelho`, `/sobre-a-caminhada`, `/sitemap.xml` e `/robots.txt`;
- os 24 capítulos de Lucas na tradução de Figueiredo, com créditos;
- o calendário dos 24 dias, apontando para o capítulo do Evangelho quando ainda não há meditação publicada;
- a meditação revisada do dia 9, em `/meditacoes/lucas-9`.

As demais meditações originais **não** estão incluídas. Para publicar uma meditação, crie `resources/content/meditations/lucas-{dia}.md`, acrescente os metadados do dia em `$published` no início de `resources/content/readings.php` e faça um novo commit/deploy. Não há edição pelo navegador.

## Verificação após o deploy

1. Confirme `/up` com resposta 200.
2. Abra `/`, `/meditacoes`, `/evangelho/lucas-1`, `/evangelho/lucas-24`, `/o-evangelho`, `/sobre-a-caminhada`, `/sitemap.xml` e `/robots.txt`.
3. Confirme que `/admin` e `/admin/login` retornam 404.
4. Verifique no HTML que dias sem meditação publicada não expõem texto, título editorial ou metadados futuros.
5. Confira a tradução identificada como Figueiredo em pelo menos um capítulo.
6. Teste leitura em 320 px, modo de leitura, cópia e compartilhamento no WhatsApp.
7. Confirme que `APP_URL` é o domínio HTTPS definitivo, pois canonical, Open Graph e sitemap dependem dele.

## Persistência, backup e recuperação

Não há banco nem bucket a preservar. O conteúdo é recuperável pelo histórico Git e pelos arquivos em `resources/content/`. Mantenha o repositório remoto e os backups do provedor Git sob controle do responsável.

Em hosts tradicionais, use o mesmo PHP/extensões, servidor apontando para `public/` e HTTPS. O servidor Artisan do Docker local não é recomendado como servidor público de produção.

## Referências oficiais

- https://laravel.com/cloud/docs/deploy-guides/laravel
- https://laravel.com/cloud/docs/deployments

O deploy externo depende da conta, repositório e domínio do usuário; preparar estes arquivos não publica o site.
