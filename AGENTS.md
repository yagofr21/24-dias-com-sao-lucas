# Instruções de desenvolvimento

- Leia PRODUCT.md, DESIGN.md e README.md antes de alterar comportamento.
- Ferramentas PHP/Composer/Node e testes rodam em Docker. Use `docker compose run --rm tools` para comandos pontuais.
- Preserve Laravel 13 e Blade; sem SPA, React, Vue ou Inertia. O projeto não usa banco de dados, autenticação, painel administrativo, uploads ou seeders.
- Todo conteúdo editorial fica em `resources/content/`: calendário e metadados em `readings.php`, textos em `meditations/*.md`, páginas em `pages.php` e `pages/*.md`, Evangelho em `figueiredo-lucas.json`.
- A disponibilidade pública é calculada em `App\Content\ReadingDay::isPubliclyAvailable()`. Nunca envie ao HTML metadados de dias em rascunho ou com data futura.
- Datas editoriais são armazenadas em UTC e exibidas em `America/Sao_Paulo`. A data de leitura é uma data, não um instante.
- Markdown usa `App\Support\Markdown`; HTML e esquemas inseguros são desabilitados. Nunca renderize Markdown como Blade.
- Não invente meditações, referências, autoria ou credenciais. Não sobrescreva conteúdo editorial existente sem pedido explícito.
- Escreva testes de comportamento antes da implementação; execute Pest, Pint e build antes de concluir.
- Use a skill Impeccable instalada em `.agents/skills/impeccable` para a interface; mantenha a direção editorial aprovada.
- Laravel Cloud hospeda a aplicação estática; não reintroduza PostgreSQL, S3, migrations ou dependência de disco persistente sem necessidade aprovada.
- Não versione `.env`, `vendor`, `node_modules`, chaves ou dados locais. Documente limitações reais em `docs/QUALITY.md`.
