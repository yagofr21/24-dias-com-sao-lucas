# Texto bíblico disponível no aplicativo

Em 09/12/2026, o usuário autorizou a utilização da tradução de António Pereira de Figueiredo como alternativa à Bíblia Pastoral da PAULUS. O aplicativo contém os 24 capítulos completos de Lucas, com 1.151 versículos numerados.

## Identificação e direitos

- Tradução: Padre António Pereira de Figueiredo (1725–1797), a partir da Vulgata.
- Texto bíblico em domínio público; não é a tradução Pastoral da PAULUS.
- Transcrição digital utilizada: Fides Viva, com ortografia atualizada pela própria fonte. O aplicativo não gerou, resumiu ou adaptou os versículos.
- Apenas os versículos foram incorporados. Notas, títulos editoriais, introduções, ilustrações e outros conteúdos do portal não foram importados.
- A [página de fontes](https://fidesviva.org/pt-BR/fontes-e-metodo) identifica a tradução e o domínio público. A seção 4 dos [termos](https://fidesviva.org/pt-BR/termos) distingue as Bíblias de domínio público do conteúdo próprio do portal.
- Um [registro histórico de edição de Figueiredo no Wikimedia Commons](https://commons.wikimedia.org/wiki/File:Portuguese_(1821)_Bible_Figueiredo_(IA_PORFIGU_DBS_HS).pdf) também documenta o domínio público da obra. Esse registro não é apresentado como a edição exata da transcrição moderna consultada.

## Arquivo e reprodução da importação

O corpus fica em database/content/figueiredo-lucas.json, com origem por capítulo, data de obtenção e hash SHA-256 do HTML consultado. As contagens de versículos e sua sequência foram verificadas em todos os capítulos antes de gravar o arquivo.

`docker compose run --rm tools php artisan app:import-figueiredo` importa o arquivo local em transação, preenchendo apenas capítulos vazios. Textos já cadastrados são preservados. O seeder padrão também utiliza esse corpus, permitindo o deploy sem depender de consultas a sites externos.

O script scripts/fetch-figueiredo.php é uma ferramenta editorial manual para reconstrução do corpus. O aplicativo não consulta a fonte externa durante a leitura. O texto permanece disponível localmente no banco e no arquivo versionável.

As fontes de transcrição seguem o padrão https://fidesviva.org/pt-BR/biblia/lucas/1 até /24. A fonte e a identificação da tradução aparecem em cada capítulo.

## Preferência pela Bíblia Pastoral

A preferência do grupo continua sendo a Bíblia Pastoral da PAULUS. Sua edição exata e a autorização de reprodução ainda precisam ser confirmadas. O rascunho de solicitação preparado no Gmail não foi enviado. Figueiredo foi disponibilizado com autorização explícita do usuário, sem atribuir seu texto à PAULUS.
