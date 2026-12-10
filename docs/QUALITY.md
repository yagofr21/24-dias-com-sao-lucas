# Verificações da aplicação — 09/12/2026

- PHP 8.5, Laravel 13 e Livewire 4 executados em Docker. Motor Docker recuperado sem excluir bancos ou volumes.
- Suíte PHP após a importação de Figueiredo: 34 testes, 175 asserções, passando em SQLite e PostgreSQL isolado.
- Suíte Chromium/Playwright anterior à importação: fluxos de leitura, preferências, administração, importação e telas 320/390/1440 px. Relatórios em work/browser-report; fixtures somente em lucas_browser.
- axe-core executado nas páginas públicas e login; testes automatizados não representam certificação WCAG.
- Build Vite, imagem Docker, Composer validate, Pint e auditorias de dependências executados. Auditorias consultadas sem avisos conhecidos.
- Detector Impeccable executado em resources, sem achados (`[]`). Layout editorial e leitura móvel inspecionados em capturas reais.
- Imagem de compartilhamento gerada em public/images/share.png; capturas em docs/previews.
- Revisão independente do domínio GospelChapter, autorização e consultas públicas não encontrou bloqueadores no escopo examinado.

## Texto bíblico

24 capítulos e 1.151 versículos obtidos da transcrição de Figueiredo identificada como domínio público. Foram conferidos número de capítulos, contagem e sequência de todos os versículos. O corpus é local, não exige API ou site externo para leitura. O importador valida tudo antes da transação e preserva conteúdo existente. Procedência: TEXTO-BIBLICO.md.

Após a importação no banco real local, Chromium abriu as 24 páginas com HTTP 200 e conferiu os 1.151 versículos em sequência no conteúdo renderizado. Tradução identificada, largura móvel sem overflow e cópia da leitura verificadas. Captura: docs/previews/figueiredo-lucas-1-mobile.png.

## Limitações reais

A edição Pastoral da PAULUS ainda depende de autorização; o texto disponível é Figueiredo, claramente identificado. As meditações originais não foram fornecidas e permanecem rascunhos. Não houve deploy externo no Laravel Cloud, teste com bucket real do usuário ou prévia WhatsApp em domínio público. Não há credencial administrativa fixa; a criação real é interativa.
