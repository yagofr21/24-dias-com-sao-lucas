<?php

use Carbon\CarbonImmutable;

/*
 * Conteúdo editorial dos 24 dias.
 *
 * O site é estático: não há banco nem painel administrativo. Para publicar uma
 * meditação, crie o arquivo resources/content/meditations/lucas-{dia}.md e
 * acrescente os metadados do dia em $published abaixo. Os dias sem metadados
 * permanecem como rascunho e não expõem a meditação no site.
 */
$published = [
    1 => [
        'title' => 'Estamos dispostos a acolher os planos de Deus ou queremos que Ele realize os nossos?',
        'excerpt' => 'Com Maria, aprendemos a confiar nos planos de Deus, acolher sua Palavra e transformar a oração em serviço e caridade.',
        'central_verse' => 'Então disse Maria: Eis-aqui a escrava do Senhor, faça-se em mim, segundo a tua palavra. E o anjo se apartou dela.',
        'central_verse_reference' => 'Lucas 1,38',
        'status' => 'published',
        'published_at' => '2026-12-01T09:00:00+00:00',
        'updated_at' => '2026-12-10T15:02:42+00:00',
    ],
    2 => [
        'title' => 'Existe lugar para Jesus em nossa vida?',
        'excerpt' => 'O nascimento de Jesus e a vida da Sagrada Família nos convidam a abrir espaço para Cristo e guardar sua Palavra no coração.',
        'central_verse' => 'Entretanto Maria conservava todas estas coisas, conferindo lá no fundo do seu coração umas com outras.',
        'central_verse_reference' => 'Lucas 2,19',
        'status' => 'published',
        'published_at' => '2026-12-02T09:00:00+00:00',
        'updated_at' => '2026-12-10T15:02:42+00:00',
    ],
    3 => [
        'title' => 'Queremos verdadeiramente mudar de vida ou apenas aliviar nossa consciência?',
        'excerpt' => 'João Batista nos chama à conversão que produz frutos concretos: uma fé que transforma nossas escolhas e nossa relação com o próximo.',
        'central_verse' => 'Fazei portanto frutos dignos de penitência, e não comeceis a dizer: Nós temos por pai a Abraão. Porque eu vos declaro que poderoso é Deus para fazer que destas pedras nasçam filhos a Abraão.',
        'central_verse_reference' => 'Lucas 3,8',
        'status' => 'published',
        'published_at' => '2026-12-03T09:00:00+00:00',
        'updated_at' => '2026-12-10T15:02:42+00:00',
    ],
    4 => [
        'title' => 'Somos fiéis a Deus quando Ele não nos oferece aquilo que desejamos?',
        'excerpt' => 'No deserto e na missão de Jesus, aprendemos a permanecer fiéis a Deus também diante das tentações, frustrações e rejeições.',
        'central_verse' => 'E Jesus lhe respondeu: Está escrito: Que o homem não vive somente do pão, mas de toda a palavra de Deus.',
        'central_verse_reference' => 'Lucas 4,4',
        'status' => 'published',
        'published_at' => '2026-12-04T09:00:00+00:00',
        'updated_at' => '2026-12-10T15:02:42+00:00',
    ],
    5 => [
        'title' => 'Estamos dispostos a lançar novamente as redes quando tudo parece ter dado errado?',
        'excerpt' => 'A confiança na Palavra de Cristo nos convida a lançar novamente as redes, acolher seu chamado e recomeçar com esperança.',
        'central_verse' => 'E respondendo Simão, lhe disse: Mestre, depois de trabalharmos toda a noite, não apanhamos coisa alguma; porém sobre a tua palavra soltarei a rede.',
        'central_verse_reference' => 'Lucas 5,5',
        'status' => 'published',
        'published_at' => '2026-12-05T09:00:00+00:00',
        'updated_at' => '2026-12-10T15:02:42+00:00',
    ],
    6 => [
        'title' => 'Amamos verdadeiramente como Cristo ou amamos somente aqueles que nos fazem bem?',
        'excerpt' => 'Jesus nos ensina a amar os inimigos, praticar a misericórdia e construir a vida sobre a escuta e a prática da sua Palavra.',
        'central_verse' => 'Sede pois misericordiosos, como também vosso Pai é misericordioso.',
        'central_verse_reference' => 'Lucas 6,36',
        'status' => 'published',
        'published_at' => '2026-12-06T09:00:00+00:00',
        'updated_at' => '2026-12-10T15:02:42+00:00',
    ],
    7 => [
        'title' => 'Reconhecemos a grandeza da misericórdia de Deus ou acreditamos que já somos suficientemente justos para não precisar dela?',
        'excerpt' => 'A fé do centurião, a viúva de Naim e a mulher perdoada nos ajudam a reconhecer a misericórdia de Deus e nossa necessidade de recebê-la.',
        'central_verse' => 'E Jesus disse para a mulher: A tua fé te salvou; vai-te em paz.',
        'central_verse_reference' => 'Lucas 7,50',
        'status' => 'published',
        'published_at' => '2026-12-07T09:00:00+00:00',
        'updated_at' => '2026-12-10T15:02:42+00:00',
    ],
    8 => [
        'title' => 'Que tipo de terreno é o nosso coração?',
        'excerpt' => 'A parábola do semeador nos convida a acolher a Palavra com perseverança e reconhecer como ela cria raízes em nosso coração.',
        'central_verse' => 'Ele respondendo, lhes disse: Minha mãe e meus irmãos são aqueles que ouvem a palavra de Deus e a põem por obra.',
        'central_verse_reference' => 'Lucas 8,21',
        'status' => 'published',
        'published_at' => '2026-12-08T09:00:00+00:00',
        'updated_at' => '2026-12-10T15:02:42+00:00',
    ],
    9 => [
        'title' => 'Até onde estamos dispostos a seguir Jesus?',
        'excerpt' => 'Seguir Jesus exige tomar a cruz de cada dia: servir sem buscar reconhecimento, descer do monte e permanecer fiéis nas pequenas renúncias.',
        'central_verse' => 'Se alguém quer vir após mim, renuncie a si mesmo, tome a sua cruz cada dia e siga-me.',
        'central_verse_reference' => 'Lucas 9,23',
        'status' => 'published',
        'published_at' => '2026-12-09T09:00:00+00:00',
        'updated_at' => '2026-12-09T12:00:00+00:00',
    ],
    10 => [
        'title' => 'Estamos tão ocupados com as coisas de Deus que esquecemos de amar aqueles que Deus coloca em nosso caminho?',
        'excerpt' => 'O bom samaritano e a escuta de Maria nos convidam a unir oração e serviço, reconhecendo Cristo em quem precisa da nossa presença e caridade.',
        'central_verse' => 'Pois vai e faze tu o mesmo.',
        'central_verse_reference' => 'Lucas 10,37',
        'status' => 'published',
        'published_at' => '2026-12-10T09:00:00+00:00',
        'updated_at' => '2026-12-10T11:18:12+00:00',
    ],
    11 => [
        'title' => 'Será que sabemos verdadeiramente rezar ou apenas aprendemos a repetir orações?',
        'excerpt' => 'Jesus nos ensina a rezar com confiança filial, perseverança e coerência, permitindo que a oração transforme nossos desejos e nossa maneira de viver.',
        'central_verse' => 'Senhor, ensina-nos a orar.',
        'central_verse_reference' => 'Lucas 11,1',
        'status' => 'published',
        'published_at' => '2026-12-11T09:00:00+00:00',
        'updated_at' => '2026-12-11T09:56:43+00:00',
    ],
    12 => [
        'title' => 'Estamos construindo uma vida para a eternidade ou apenas acumulando coisas que um dia teremos de deixar?',
        'excerpt' => 'Jesus nos convida ao desprendimento, à confiança na Providência e à vigilância, reconhecendo em Deus o tesouro que permanece.',
        'central_verse' => 'Porque onde está o vosso tesouro, aí estará também o vosso coração.',
        'central_verse_reference' => 'Lucas 12,34',
        'status' => 'published',
        'published_at' => '2026-12-12T09:00:00+00:00',
        'updated_at' => '2026-12-13T21:48:25+00:00',
    ],
    13 => [
        'title' => 'Estamos produzindo os frutos que Deus espera de nós ou apenas ocupando espaço na sua vinha?',
        'excerpt' => 'A paciência de Deus nos oferece tempo para a conversão: acolher sua graça, atravessar a porta estreita e produzir frutos de caridade.',
        'central_verse' => 'Porfiai a entrar pela porta estreita; porque vos digo que muitos procurarão entrar e não poderão.',
        'central_verse_reference' => 'Lucas 13,24',
        'status' => 'published',
        'published_at' => '2026-12-13T09:00:00+00:00',
        'updated_at' => '2026-12-13T21:48:25+00:00',
    ],
    14 => [
        'title' => 'Desejamos verdadeiramente seguir Jesus ou estamos dispostos a segui-lo somente enquanto isso não nos custa nada?',
        'excerpt' => 'Jesus nos chama à humildade, ao amor gratuito e ao desprendimento, para responder ao seu convite e segui-lo também nas renúncias.',
        'central_verse' => 'Assim, pois, qualquer de vós que não renuncia a tudo o que possui não pode ser meu discípulo.',
        'central_verse_reference' => 'Lucas 14,33 — Tradução de sentido',
        'status' => 'published',
        'published_at' => '2026-12-14T09:00:00+00:00',
        'updated_at' => '2026-12-14T11:59:27+00:00',
    ],
    15 => [
        'title' => 'Será que compreendemos verdadeiramente a alegria de Deus quando um pecador retorna para casa?',
        'excerpt' => 'A ovelha perdida, a dracma e os dois filhos revelam a misericórdia do Pai e nos convidam à conversão, à reconciliação e à alegria pelo retorno dos irmãos.',
        'central_verse' => 'Levantar-me-ei e irei buscar a meu pai, e dir-lhe-ei: Pai, pequei contra o céu e diante de ti;',
        'central_verse_reference' => 'Lucas 15,18',
        'status' => 'published',
        'published_at' => '2026-12-15T09:00:00+00:00',
        'updated_at' => '2026-12-15T12:05:31+00:00',
    ],
    16 => [
        'title' => 'Estamos utilizando os bens que Deus nos confiou para alcançar aquilo que permanece eternamente?',
        'excerpt' => 'Jesus nos convida a ser fiéis nas pequenas coisas e a reconhecer quem precisa de ajuda à nossa porta, como Lázaro.',
        'central_verse' => 'O que é fiel no menos, também é fiel no mais; e o que é injusto no pouco, também é injusto no muito.',
        'central_verse_reference' => 'Lucas 16,10',
        'status' => 'published',
        'published_at' => '2026-12-16T09:00:00+00:00',
        'updated_at' => '2026-12-17T10:38:08+00:00',
    ],
    17 => [
        'title' => 'Procuramos Deus com a mesma intensidade para agradecer com que o procuramos para pedir?',
        'excerpt' => 'Dos dez leprosos curados, um voltou para agradecer. Seu gesto nos convida a procurar Jesus também depois de recebermos o que pedimos.',
        'central_verse' => 'E disse para ele: Levanta-te, vai; que a tua fé te salvou.',
        'central_verse_reference' => 'Lucas 17,19',
        'status' => 'published',
        'published_at' => '2026-12-17T09:00:00+00:00',
        'updated_at' => '2026-12-17T10:38:08+00:00',
    ],
    18 => [
        'title' => 'Continuamos confiando em Deus quando nossas orações parecem não receber resposta?',
        'excerpt' => 'A viúva perseverante e o cego de Jericó nos convidam a insistir na oração e a escutar quem pede ajuda à beira do caminho.',
        'central_verse' => 'Digo-vos que ele os vingará bem depressa. Mas quando vier o Filho do Homem, julgais vós que achará ele alguma fé na terra?',
        'central_verse_reference' => 'Lucas 18,8',
        'status' => 'published',
        'published_at' => '2026-12-18T09:00:00+00:00',
        'updated_at' => '2026-12-18T10:11:31+00:00',
    ],
];

return array_map(function (int $day) use ($published): array {
    $date = sprintf('2026-12-%02d', $day);

    $reading = [
        'day_number' => $day,
        'chapter_number' => $day,
        'reading_date' => $date,
        'title' => "Lucas {$day}",
        'slug' => "lucas-{$day}",
        'bible_reference' => "Lucas {$day}",
        'excerpt' => null,
        'content_markdown' => null,
        'central_verse' => null,
        'central_verse_reference' => null,
        'status' => 'draft',
        'published_at' => CarbonImmutable::create(2026, 12, $day, 6, 0, 0, 'America/Sao_Paulo')->utc()->toIso8601String(),
        'updated_at' => '2026-12-01T00:00:00+00:00',
    ];

    if (isset($published[$day])) {
        $path = resource_path(sprintf('content/meditations/lucas-%d.md', $day));

        if (! is_file($path)) {
            abort(500, "Meditação publicada sem arquivo: {$path}");
        }

        $reading = array_replace($reading, $published[$day], [
            'content_markdown' => trim(file_get_contents($path)),
        ]);
    }

    return $reading;
}, range(1, 24));
