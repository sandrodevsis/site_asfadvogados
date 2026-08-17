<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\User;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $creatorId = User::query()->orderBy('id')->value('id');

        if (! $creatorId) {
            return;
        }

        $articles = [
            [
                'slug' => 'taf',
                'tag' => 'Concursos',
                'title' => 'Reprovei no TAF. Dá para reverter?',
                'excerpt' => 'Cronômetro fantasma, marcação incorreta e regras alteradas no meio do certame. Veja o que fazer antes de judicializar.',
                'sort_order' => 1,
                'body' => <<<'BODY'
O Teste de Aptidão Física (TAF) é um dos principais desafios de quem se prepara para carreiras militares e policiais — e uma das fases que mais reprova candidatos. Se isso aconteceu com você, vale a pena entender o que pode ser feito.

Antes de tudo, é importante saber que o TAF deve acontecer em condições equivalentes para todos os candidatos, respeitando a transparência do processo. Infelizmente, reprovações ilegais são comuns: cronômetro fantasma, inovação de regras não previstas em edital, marcação incorreta pelos avaliadores, falta de razoabilidade e proporcionalidade na aplicação.

Se você foi considerado inapto, em muitos casos é possível reverter a decisão. O primeiro passo é sempre recorrer administrativamente — por mais improvável que pareça, o recurso é levado em consideração caso o caso avance para a via judicial.

Se o recurso for indeferido, a alternativa é judicializar. Mas antes disso, vale buscar orientação técnica para avaliar a viabilidade: existem diversos precedentes em que a jurisprudência flexibiliza regras do edital com base em princípios fundamentais, nas particularidades do caso concreto, ou até por meio de perícia técnica.

✓ Orientação importante: sempre solicite a gravação do seu TAF. É um direito seu e pode ser decisivo para comprovar uma ilegalidade.
BODY,
            ],
            [
                'slug' => 'recurso',
                'tag' => 'Concursos',
                'title' => 'Recurso administrativo: a primeira linha de defesa do concurseiro',
                'excerpt' => 'Por que preparar um recurso técnico logo no início do certame pode mudar todo o resultado.',
                'sort_order' => 2,
                'body' => <<<'BODY'
É comum que ilegalidades cometidas pela banca examinadora apareçam já nas primeiras fases do certame e se repitam ao longo de todas as etapas — do gabarito preliminar à investigação social. Por isso, o recurso administrativo é uma das ferramentas mais estratégicas à disposição do candidato.

Um recurso bem fundamentado tecnicamente pode reverter questões com erro grosseiro, divergência em relação ao edital ou aplicação incorreta de critérios de correção — muitas vezes sem a necessidade de judicializar o caso.

Além disso, mesmo quando o recurso é indeferido, ele cumpre um papel importante: demonstra que a ilegalidade foi levantada tempestivamente, o que fortalece a posição do candidato caso o caminho seguinte seja a via judicial.

Contar com um especialista para preparar o recurso — em vez de utilizar modelos genéricos — costuma ser o que diferencia um recurso que é analisado com atenção de um que é indeferido por falta de fundamentação técnica.
BODY,
            ],
            [
                'slug' => 'dividas',
                'tag' => 'Empresarial',
                'title' => 'Dívidas bancárias e capital de giro: como proteger sua empresa na crise',
                'excerpt' => 'Como reestruturar passivos sem comprometer a operação e o crescimento da empresa.',
                'sort_order' => 3,
                'body' => <<<'BODY'
Dívidas bancárias fazem parte da rotina de boa parte das empresas — o problema começa quando elas comprometem o capital de giro e colocam em risco a operação do negócio. Nesses casos, esperar raramente é a melhor estratégia.

Contratos bancários muitas vezes trazem cláusulas abusivas, encargos acima do praticado no mercado ou condições que dificultam a renegociação. Uma revisão técnica desses contratos pode reduzir significativamente o peso das dívidas no caixa da empresa.

Quando o passivo já compromete a continuidade do negócio, a reestruturação de dívidas — negociada judicial ou extrajudicialmente — permite reorganizar prazos, encargos e garantias sem interromper a operação.

Isso vale tanto para a empresa quanto para o empresário que responde pessoalmente por dívidas do negócio. Com planejamento jurídico adequado, é possível proteger o patrimônio pessoal e preservar o fôlego para continuar crescendo — porque crise não impede crescimento, quando há estratégia por trás.
BODY,
            ],
        ];

        foreach ($articles as $article) {
            Article::query()->updateOrCreate(
                ['slug' => $article['slug']],
                [
                    ...$article,
                    'created_by' => $creatorId,
                    'disabled_at' => null,
                ],
            );
        }
    }
}
