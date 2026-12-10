# Verificações da aplicação — 09/12/2026

- PHP 8.5, Laravel 13 e Blade executados em Docker. O projeto não usa banco de dados, Livewire, autenticação, painel, uploads ou seeders.
- Suíte PHP da aplicação estática: **11 testes, 271 asserções**, passando sem banco de dados. Os testes cobrem rotas públicas, calendário, disponibilidade, corpus bíblico, sanitização de Markdown, metadados, publicação do dia 9 e ausência de `/admin`.
- Suíte Chromium/Playwright: **5 testes, 52,0 s**, cobrindo jornada, filtros, leitura do Evangelho, meditação publicada, preferências locais, cópia, impressão, armazenamento indisponível, skip link e telas 320/390/1440 px. Relatório em `work/browser-report`.
- axe-core executado nas páginas públicas em 320, 390 e 1440 px; nenhuma violação WCAG 2.2 AA detectada nas varreduras automatizadas. Testes automatizados não representam certificação WCAG.
- Build Vite, imagem Docker, Composer validate, Pint (32 arquivos) e auditorias de dependências executados. `composer audit` e `npm audit` sem avisos conhecidos.
- Pint aprovado em 32 arquivos após a remoção do painel e da camada de banco.
- Imagem de compartilhamento em `public/images/share.png`; capturas em `docs/previews`.
- Revisão do fluxo público confirmou que dias em rascunho ou com data futura não aparecem em URLs diretas, listagem, navegação, sitemap ou metadados.

## Texto bíblico

24 capítulos e 1.151 versículos obtidos da transcrição de Figueiredo identificada como domínio público. Foram conferidos número de capítulos, contagem e sequência de todos os versículos. O corpus fica em `resources/content/figueiredo-lucas.json`; não exige banco, API ou site externo para leitura. `App\Content\ContentRepository` valida o arquivo antes de renderizar e falha explicitamente se houver capítulo ou versículo fora de ordem. Procedência: `docs/TEXTO-BIBLICO.md`.

O Chromium abriu os 24 capítulos com HTTP 200 e conferiu os 1.151 versículos em sequência no conteúdo renderizado. Tradução identificada, largura móvel sem overflow e cópia da leitura verificadas. Captura: `docs/previews/evangelho-mobile.png`.

## Limitações reais

A edição Pastoral da PAULUS ainda depende de autorização; o texto disponível é Figueiredo, claramente identificado. A meditação do dia 9 foi fornecida e publicada; as demais permanecem como rascunhos, sem texto inventado. Publicar uma nova meditação exige criar o arquivo em `resources/content/meditations/`, acrescentar os metadados em `resources/content/readings.php` e fazer novo deploy. Não houve deploy externo no Laravel Cloud nem prévia WhatsApp em domínio público. As capturas são de ambiente local e não substituem teste em produção.
