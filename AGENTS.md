# Instruções de desenvolvimento

- Leia PRODUCT.md, DESIGN.md e README.md antes de alterar comportamento.
- Ferramentas PHP/Composer/Node e testes rodam em Docker. Use docker compose run --rm tools para comandos pontuais.
- Preserve Laravel 13, Livewire 4 e Blade; sem SPA, React, Vue ou Inertia.
- Toda consulta pública de meditações deve usar ReadingDay::publiclyAvailable(). Nunca envie metadados editoriais futuros ao navegador.
- Datas persistidas em UTC; entrada e exibição em America/Sao_Paulo; data de leitura é date.
- Toda ação Livewire administrativa verifica Gate administer, inclusive uploads e importação.
- Markdown usa App\Support\Markdown; HTML e esquemas inseguros desabilitados. Nunca renderizar Markdown como Blade.
- Não invente meditações, referências, autoria ou credenciais. Seeder idempotente não sobrescreve conteúdo existente.
- Escreva testes de comportamento antes da implementação; execute Pest, Pint e build antes de concluir.
- Use a skill Impeccable instalada em .agents/skills/impeccable para a interface; mantenha a direção editorial aprovada.
- Laravel Cloud usa PostgreSQL e armazenamento S3 compatível; não persista uploads no disco efêmero de produção.
- Não versione .env, vendor, node_modules, dados de banco ou chaves. Documente limitações reais em docs/QUALITY.md.
