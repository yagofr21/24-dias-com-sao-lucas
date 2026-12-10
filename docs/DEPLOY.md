# Deploy no Laravel Cloud

Este projeto usa Docker para ferramentas locais e testes. No Laravel Cloud, selecione o runtime PHP 8.5; o Dockerfile de desenvolvimento não é o servidor de produção. Publique a raiz desta aplicação em um repositório Git privado ou público e conecte a branch desejada ao ambiente Cloud.

## Infraestrutura

1. Anexe PostgreSQL na mesma região do ambiente. Não use SQLite no Cloud: o filesystem é efêmero.
2. Anexe um bucket de Object Storage S3 compatível para capas. O pacote Flysystem S3 acompanha a aplicação. Configure URL pública do bucket para capas editoriais; mantenha as credenciais secretas. Use acesso temporário para arquivos privados se adicionar esse recurso futuramente.
3. Use CACHE_STORE=database e SESSION_DRIVER=database; as migrations incluem as tabelas necessárias. Não são necessários Redis, filas ou scheduler para liberar meditações.

## Variáveis

Configure APP_ENV=production, APP_DEBUG=false, APP_URL com o domínio HTTPS real, APP_LOCALE=pt_BR, SESSION_SECURE_COOKIE=true e uma APP_KEY exclusiva. Gere a chave com `docker compose run --rm tools php artisan key:generate --show` e copie-a para o gerenciador de segredos do Cloud, sem versionar.

As credenciais de PostgreSQL e do bucket são injetadas pelos recursos anexados. Confirme DB_CONNECTION=pgsql e FILESYSTEM_DISK=s3 e verifique AWS_ACCESS_KEY_ID, AWS_SECRET_ACCESS_KEY, AWS_DEFAULT_REGION, AWS_BUCKET, AWS_ENDPOINT, AWS_URL e AWS_USE_PATH_STYLE_ENDPOINT conforme o bucket. Não copie os valores de desenvolvimento.

## Build

```sh
composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction
npm ci --audit=false
npm run build
php artisan optimize
```

Nenhum provider acessa tabelas durante o build. As dependências de desenvolvimento Node são necessárias para compilar Vite; não use npm ci --omit=dev antes do build.

## Deploy commands

```sh
php artisan migrate --force
php artisan db:seed --force
```

O seeder é idempotente e não sobrescreve meditações ou páginas existentes. Não gera administrador, senha ou textos de demonstração. Não execute migrations destrutivas como migrate:fresh em produção. Não execute storage:link para uploads no Cloud; o bucket substitui o disco local.

## Primeiro acesso e verificação

No terminal seguro do ambiente, execute `php artisan app:create-admin`. O comando solicita nome, e-mail e senha sem incluir segredos nos argumentos. Não use contas de teste em produção.

Valide /up, home, apresentação do Evangelho, os 24 dias, login e prévia. Importe um texto original em rascunho, revise, programe às 06h00 de São Paulo e confirme que a URL direta retorna 404 antes do horário. Faça upload de uma capa e confira seu acesso público e crédito. Configure relógio/UTC no ambiente conforme runtime padrão; não altere APP_TIMEZONE para armazenar datas locais.

## Persistência, backup e recuperação

Banco e bucket devem ter retenção/backups definidos no provedor. Antes de publicar conteúdo original, faça um backup PostgreSQL e confira como restaurar em um ambiente separado. Teste periodicamente restauração do banco e recuperação das imagens. Nunca guarde backups na pasta public ou no Git.

Em hosts tradicionais, use o mesmo PHP/extensões e PostgreSQL, servidor apontando para public/, HTTPS e processo web apropriado. Uploads em disco exigem volume persistente e storage:link somente nesse ambiente. No Docker local, app usa servidor de desenvolvimento Artisan, que não é recomendado como servidor público de produção.

## Referências oficiais

- https://laravel.com/cloud/docs/deploy-guides/laravel
- https://laravel.com/cloud/docs/resources/object-storage
- https://laravel.com/cloud/docs/deployments

O deploy externo depende da conta, repositório e recursos do usuário; preparar estes arquivos não publica o site.
