<?php

namespace App\Support;

final class SiteModuleDefaults
{
    /**
     * @return list<array{
     *     slug: string,
     *     title: string,
     *     eyebrow: string,
     *     heading: string,
     *     section_anchor: string,
     *     is_published: bool,
     *     sort_order: int,
     *     content: array<string, mixed>
     * }>
     */
    public static function all(): array
    {
        return [
            self::quemSomos(),
            self::socios(),
            self::areas(),
            self::valores(),
            self::equipe(),
            self::avaliacoes(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function quemSomos(): array
    {
        return [
            'slug' => 'quem-somos',
            'title' => 'Quem Somos',
            'eyebrow' => 'QUEM SOMOS',
            'heading' => "Um escritório,\nduas causas.",
            'section_anchor' => 'sobre',
            'is_published' => true,
            'sort_order' => 1,
            'content' => [
                'body' => 'Somos um escritório de advocacia com atuação nacional, presente em 24 estados e com mais de 3 mil clientes atendidos. Temos ampla experiência em Direito Público, especialmente na defesa de candidatos em concursos públicos e de servidores públicos, na esfera administrativa e judicial.'."\n\n".'Além do Direito Público, atuamos em Direito Empresarial Bancário — na gestão e reestruturação de passivos bancários de empresas e empresários endividados, ajudando negócios a atravessar a crise sem perder o fôlego para crescer.'."\n\n".'Sob a liderança de Dr. Silas Adauto e Dra. Nayara França, somos reconhecidos nacionalmente pela atuação especializada, pelo atendimento próximo e pelo acompanhamento individualizado de cada caso. Dr. Silas, ex-concurseiro aprovado, entende na pele os desafios de quem estuda para um cargo público — e aplica essa mesma proximidade para proteger empresários endividados ou em reestruturação.',
                'stat1Value' => '24',
                'stat1Label' => 'Estados atendidos',
                'stat2Value' => '3.000+',
                'stat2Label' => 'Clientes atendidos',
                'stat3Value' => '2',
                'stat3Label' => 'Áreas de atuação nacional',
                'paragraphs' => [
                    'Somos um escritório de advocacia com atuação nacional, presente em 24 estados e com mais de 3 mil clientes atendidos. Temos ampla experiência em Direito Público, especialmente na defesa de candidatos em concursos públicos e de servidores públicos, na esfera administrativa e judicial.',
                    'Além do Direito Público, atuamos em Direito Empresarial Bancário — na gestão e reestruturação de passivos bancários de empresas e empresários endividados, ajudando negócios a atravessar a crise sem perder o fôlego para crescer.',
                    'Sob a liderança de Dr. Silas Adauto e Dra. Nayara França, somos reconhecidos nacionalmente pela atuação especializada, pelo atendimento próximo e pelo acompanhamento individualizado de cada caso. Dr. Silas, ex-concurseiro aprovado, entende na pele os desafios de quem estuda para um cargo público — e aplica essa mesma proximidade para proteger empresários endividados ou em reestruturação.',
                ],
                'stats' => [
                    ['value' => '24', 'label' => 'Estados atendidos'],
                    ['value' => '3.000+', 'label' => 'Clientes atendidos'],
                    ['value' => '2', 'label' => 'Áreas de atuação nacional'],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function socios(): array
    {
        return [
            'slug' => 'socios',
            'title' => 'Sócios',
            'eyebrow' => 'SÓCIOS FUNDADORES',
            'heading' => 'Quem lidera o escritório.',
            'section_anchor' => 'socios',
            'is_published' => true,
            'sort_order' => 2,
            'content' => [],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function areas(): array
    {
        return [
            'slug' => 'areas',
            'title' => 'Área de Atuação',
            'eyebrow' => 'ÁREAS DE ATUAÇÃO',
            'heading' => 'Áreas de atuação. Uma mesma entrega técnica.',
            'section_anchor' => 'areas',
            'is_published' => true,
            'sort_order' => 3,
            'content' => [
                'coming_soon' => 'Direito Militar — em breve',
                'tabs' => [
                    'concursos' => [
                        'label' => 'Concursos',
                        'tagline' => 'Seu cargo, sua aprovação, sua carreira — não desista antes de lutar.',
                        'cta' => 'Quero saber mais sobre Concursos →',
                        'area_label' => 'Concursos',
                        'items' => [
                            ['num' => '01', 'title' => 'Recurso administrativo', 'desc' => 'Preparação técnica do recurso para reverter ilegalidades já na via administrativa.'],
                            ['num' => '02', 'title' => 'Processos judiciais', 'desc' => 'Atuação em todas as instâncias quando a via administrativa se esgota.'],
                            ['num' => '03', 'title' => 'Prova objetiva', 'desc' => 'Revisão de gabaritos com erros, divergências de edital ou questões ilegais.'],
                            ['num' => '04', 'title' => 'Prova discursiva', 'desc' => 'Contestação de correções subjetivas feitas em desacordo com o edital.'],
                            ['num' => '05', 'title' => 'Teste de aptidão física (TAF)', 'desc' => 'Reversão de reprovações por cronômetro fantasma, marcação incorreta e abusos na aplicação.'],
                            ['num' => '06', 'title' => 'Avaliação psicológica', 'desc' => 'Questionamento de laudos genéricos ou aplicados fora da técnica correta.'],
                            ['num' => '07', 'title' => 'Avaliação médica', 'desc' => 'Reversão judicial de laudos sem fundamentação ou com erros grosseiros.'],
                            ['num' => '08', 'title' => 'Investigação social', 'desc' => 'Suporte no preenchimento da FIC e defesa em caso de eliminação.'],
                            ['num' => '09', 'title' => 'Heteroidentificação', 'desc' => 'Análise de viabilidade para candidatos pardos ou negros eliminados na fase de cotas.'],
                            ['num' => '10', 'title' => 'Candidato PCD e autista', 'desc' => 'Defesa do acesso às vagas de cotas e reversão de eliminações injustas.'],
                            ['num' => '11', 'title' => 'Preterição arbitrária', 'desc' => 'Atuação contra a preterição de aprovados em favor de terceirizados.'],
                            ['num' => '12', 'title' => 'Vagas e nomeação', 'desc' => 'Proteção de vagas e nomeações ameaçadas por prazo, lista ou convocação.'],
                        ],
                    ],
                    'servidores' => [
                        'label' => 'Servidores Públicos',
                        'tagline' => 'Seu cargo não pode virar estatística. Vamos defendê-lo com técnica.',
                        'cta' => 'Quero saber mais sobre Servidores Públicos →',
                        'area_label' => 'Servidores Públicos',
                        'items' => [
                            ['num' => '01', 'title' => 'Processo Administrativo Disciplinar (PAD)', 'desc' => 'Defesa técnica em todas as fases do PAD, revertendo ilegalidades praticadas por órgãos e comissões.'],
                            ['num' => '02', 'title' => 'Perseguição funcional', 'desc' => 'Atuação em casos de perseguição rotineira contra servidores, com argumentos sólidos para reverter o cenário.'],
                            ['num' => '03', 'title' => 'Cargos de direção e chefia', 'desc' => 'Experiência na defesa de gestores, diretores e servidores em cargos de confiança.'],
                            ['num' => '04', 'title' => 'Análise de viabilidade', 'desc' => 'Avaliação transparente da viabilidade administrativa ou judicial antes de qualquer ação — sem vender ilusão.'],
                            ['num' => '05', 'title' => 'Recurso administrativo e judicial', 'desc' => 'Atuação técnica para resguardar o cargo e reverter decisões ilegais em qualquer instância.'],
                            ['num' => '06', 'title' => 'Atendimento nacional', 'desc' => 'Processos 100% online: atendemos servidores públicos de todos os estados do Brasil.'],
                        ],
                    ],
                    'empresarial' => [
                        'label' => 'Direito Empresarial',
                        'tagline' => 'Crise não impede crescimento — quando há estratégia jurídica por trás.',
                        'cta' => 'Quero saber mais sobre Direito Empresarial →',
                        'area_label' => 'Direito Empresarial',
                        'items' => [
                            ['num' => '01', 'title' => 'Dívidas bancárias e empréstimos', 'desc' => 'Renegociação técnica para reduzir o peso das dívidas no caixa da empresa.'],
                            ['num' => '02', 'title' => 'Contratos bancários', 'desc' => 'Revisão de cláusulas abusivas em operações de crédito e financiamento.'],
                            ['num' => '03', 'title' => 'Capital de giro', 'desc' => 'Estratégias jurídicas para preservar o fluxo de caixa em momentos de aperto.'],
                            ['num' => '04', 'title' => 'Passivo tributário', 'desc' => 'Planejamento e defesa em autuações e cobranças de impostos.'],
                            ['num' => '05', 'title' => 'Reestruturação de passivos', 'desc' => 'Reorganização das dívidas da empresa para viabilizar a continuidade do negócio.'],
                            ['num' => '06', 'title' => 'Proteção jurídica empresarial', 'desc' => 'Blindagem preventiva do patrimônio e das operações da empresa.'],
                            ['num' => '07', 'title' => 'Empresário endividado', 'desc' => 'Suporte jurídico para quem responde pessoalmente por dívidas do negócio.'],
                            ['num' => '08', 'title' => 'Perdas nos negócios', 'desc' => 'Reestruturação e defesa em cenários de queda de faturamento e crise.'],
                        ],
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function valores(): array
    {
        return [
            'slug' => 'valores',
            'title' => 'Valores',
            'eyebrow' => 'VALORES INEGOCIÁVEIS',
            'heading' => 'O que nos guia em cada caso.',
            'section_anchor' => 'valores',
            'is_published' => true,
            'sort_order' => 4,
            'content' => [
                'items' => [
                    [
                        'num' => '01',
                        'title' => 'Transparência',
                        'text' => 'Direcionamos cada caso conforme a verdade do que acreditamos — mesmo quando a melhor orientação é aguardar ou não entrar com a ação. Somos responsáveis com o seu tempo e o seu dinheiro.',
                    ],
                    [
                        'num' => '02',
                        'title' => 'Acolhimento',
                        'text' => 'Entrar com uma ação é um momento delicado. Por isso, atendemos com empatia e humanidade, para que a sua luta nunca seja solitária.',
                    ],
                    [
                        'num' => '03',
                        'title' => 'Atendimento',
                        'text' => 'Mais de 44% dos clientes já tiveram experiências negativas com escritórios de advocacia. Nosso compromisso é ressignificar essa experiência desde o primeiro contato.',
                    ],
                    [
                        'num' => '04',
                        'title' => 'Comprometimento e perseverança',
                        'text' => 'Buscamos constante atualização técnica e as melhores jurisprudências para defender nossos clientes — e lutamos em todas as instâncias necessárias.',
                    ],
                    [
                        'num' => '05',
                        'title' => 'Comunicação clara e ética',
                        'text' => 'Você deve entender cada etapa do seu processo. A ética é a bússola que guia tudo o que fazemos.',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function equipe(): array
    {
        return [
            'slug' => 'equipe',
            'title' => 'Nosso time',
            'eyebrow' => 'NOSSO TIME',
            'heading' => 'Pessoas por trás da técnica.',
            'section_anchor' => 'equipe',
            'is_published' => true,
            'sort_order' => 5,
            'content' => [
                'photo' => '/images/asf/equipe.jpg',
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function avaliacoes(): array
    {
        return [
            'slug' => 'avaliacoes',
            'title' => 'Avaliações',
            'eyebrow' => 'PROVA SOCIAL',
            'heading' => 'Avaliações de quem já confiou no nosso trabalho.',
            'section_anchor' => 'avaliacoes',
            'is_published' => true,
            'sort_order' => 6,
            'content' => [
                'google_url' => 'https://www.google.com.br/search?kgmid=%2Fg%2F11nn40c4t_&hl=pt-BR&q=ASF+ADVOGADOS',
                'google_label' => 'Ver todas no Google →',
                'reviews' => [
                    [
                        'name' => 'João Vitor',
                        'text' => 'Não há adjetivos que possam descrever a gratidão que tenho ao escritório ASF Advogados. Desde o início, o Dr. Bruno teve total empatia e paciência em me explicar cada parte do processo.',
                    ],
                    [
                        'name' => 'Juciara Mota',
                        'text' => 'Fui atendida com prontidão, cortesia e rapidez. Silas demonstrou amplo conhecimento técnico e segurança na condução do caso — a liminar foi concedida em cerca de três horas.',
                    ],
                    [
                        'name' => 'Luí Campos',
                        'text' => 'O trabalho de vocês foi simplesmente excepcional. Demonstraram um preparo técnico gigante, rebatendo ponto a ponto a injustiça da minha eliminação.',
                    ],
                    [
                        'name' => 'Giovanna Santos',
                        'text' => 'Elogio ao Dr. Silas, muito atencioso no meu caso e que não mediu esforços para ganhar a causa. Graças ao trabalho desses profissionais, fui reintegrada no meu concurso.',
                    ],
                    [
                        'name' => 'Raylane Martins',
                        'text' => 'Trabalho impecável do Bruno e do Silas. Em um momento de muita ansiedade, me acolheram, ouviram e me passaram toda a segurança que eu precisava.',
                    ],
                ],
            ],
        ];
    }
}
