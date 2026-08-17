import type { PanelIconName } from '@/types/panel';
import { index as contentArticles } from '@/routes/content/articles';
import { edit as editModule } from '@/routes/content/site';
import { dashboard } from '@/routes';
import { index as processosIndex } from '@/routes/processos';
import { site as siteSettings } from '@/routes/settings';
import { index as usersIndex } from '@/routes/users';
import type { RouteDefinition } from '@/wayfinder';

export type AdminSection =
    | 'overview'
    | 'leads'
    | 'processos'
    | 'quem-somos'
    | 'socios'
    | 'areas'
    | 'valores'
    | 'equipe'
    | 'avaliacoes'
    | 'articles'
    | 'users'
    | 'settings';

export type AdminNavItem = {
    key: AdminSection;
    label: string;
    icon: PanelIconName;
    href: RouteDefinition<'get'>;
    countKey?: string;
};

export type AdminNavGroup = {
    label: string;
    items: AdminNavItem[];
};

export const adminTitles: Record<AdminSection, string> = {
    overview: 'Visão geral',
    leads: 'Contatos recebidos',
    processos: 'Processos CNJ',
    'quem-somos': 'Editar seção "Quem somos"',
    socios: 'Editar seção "Sócios fundadores"',
    areas: 'Editar seção "Áreas de atuação"',
    valores: 'Editar seção "Valores inegociáveis"',
    equipe: 'Editar seção "Nosso time"',
    avaliacoes: 'Editar seção "Avaliações"',
    articles: 'Artigos',
    users: 'Usuários e permissões',
    settings: 'Configurações',
};

const moduleEditTitles: Record<string, string> = {
    'quem-somos': adminTitles['quem-somos'],
    socios: adminTitles.socios,
    areas: adminTitles.areas,
    valores: adminTitles.valores,
    equipe: adminTitles.equipe,
    avaliacoes: adminTitles.avaliacoes,
};

export const adminNavGroups: AdminNavGroup[] = [
    {
        label: 'PAINEL',
        items: [
            {
                key: 'overview',
                label: 'Visão geral',
                icon: 'overview',
                href: dashboard(),
            },
            {
                key: 'leads',
                label: 'Contatos recebidos',
                icon: 'mail',
                href: dashboard({ query: { section: 'leads' } }),
                countKey: 'leads',
            },
            {
                key: 'processos',
                label: 'Processos CNJ',
                icon: 'briefcase',
                href: processosIndex(),
                countKey: 'processos',
            },
        ],
    },
    {
        label: 'CONTEÚDO DO SITE',
        items: [
            {
                key: 'quem-somos',
                label: 'Quem somos',
                icon: 'info',
                href: editModule('quem-somos'),
            },
            {
                key: 'socios',
                label: 'Sócios',
                icon: 'partners',
                href: editModule('socios'),
                countKey: 'socios',
            },
            {
                key: 'areas',
                label: 'Áreas de atuação',
                icon: 'briefcase',
                href: editModule('areas'),
                countKey: 'areas',
            },
            {
                key: 'valores',
                label: 'Valores',
                icon: 'shield-check',
                href: editModule('valores'),
                countKey: 'valores',
            },
            {
                key: 'equipe',
                label: 'Nosso time',
                icon: 'team',
                href: editModule('equipe'),
                countKey: 'time',
            },
            {
                key: 'avaliacoes',
                label: 'Avaliações',
                icon: 'star',
                href: editModule('avaliacoes'),
                countKey: 'avaliacoes',
            },
            {
                key: 'articles',
                label: 'Artigos',
                icon: 'file',
                href: contentArticles(),
                countKey: 'content',
            },
        ],
    },
    {
        label: 'GOVERNANÇA',
        items: [
            {
                key: 'users',
                label: 'Usuários e permissões',
                icon: 'shield-user',
                href: usersIndex(),
                countKey: 'users',
            },
            {
                key: 'settings',
                label: 'Configurações',
                icon: 'settings',
                href: siteSettings(),
            },
        ],
    },
];

export const adminNavItems: AdminNavItem[] = adminNavGroups.flatMap(
    (group) => group.items,
);

export function adminPageTitle(url: string): string {
    const [path, queryString] = url.split('?');
    const from = new URLSearchParams(queryString ?? '').get('from');

    if (path.startsWith('/dashboard/metricas')) {
        return 'Métricas do site';
    }

    if (path.startsWith('/configuracoes')) {
        return 'Configurações';
    }

    if (path.startsWith('/settings/security')) {
        return 'Segurança';
    }

    if (path.startsWith('/settings')) {
        return 'Perfil';
    }

    if (path.startsWith('/processos/')) {
        return 'Acompanhar processo';
    }

    if (path.startsWith('/processos')) {
        return 'Processos CNJ';
    }

    if (path.startsWith('/conteudo/artigos/novo')) {
        return 'Novo artigo';
    }

    if (/^\/conteudo\/artigos\/\d+\/editar/.test(path)) {
        return 'Editar artigo';
    }

    if (path.startsWith('/conteudo/artigos')) {
        return 'Artigos';
    }

    if (path.startsWith('/conteudo/site/equipe/membros/novo')) {
        return from === 'socios' ? 'Adicionar sócio' : 'Adicionar membro da equipe';
    }

    if (path.startsWith('/conteudo/site/equipe/membros')) {
        return from === 'socios' ? 'Editar sócio' : 'Editar membro da equipe';
    }

    if (path.startsWith('/conteudo/site/valores/itens/novo')) {
        return 'Adicionar valor';
    }

    if (path.startsWith('/conteudo/site/valores/itens')) {
        return 'Editar valor';
    }

    if (path.match(/\/conteudo\/site\/areas\/[^/]+\/itens\/novo/)) {
        return 'Adicionar card';
    }

    if (path.match(/\/conteudo\/site\/areas\/[^/]+\/itens/)) {
        return 'Editar card';
    }

    if (path.startsWith('/conteudo/site/avaliacoes/itens/novo')) {
        return 'Adicionar avaliação';
    }

    if (path.startsWith('/conteudo/site/avaliacoes/itens')) {
        return 'Editar avaliação';
    }

    const match = path.match(/\/conteudo\/site\/([^/]+)\/editar/);

    if (match?.[1] && moduleEditTitles[match[1]]) {
        return moduleEditTitles[match[1]];
    }

    if (path === '/conteudo/site' || path.startsWith('/conteudo/site')) {
        return 'Módulos do site';
    }

    return adminTitles[adminSectionFromUrl(url)];
}

export function adminSectionFromUrl(url: string): AdminSection {
    const [path, queryString] = url.split('?');
    const section = new URLSearchParams(queryString ?? '').get('section');

    if (path.startsWith('/configuracoes')) {
        return 'settings';
    }

    if (path.startsWith('/settings')) {
        return 'settings';
    }

    if (path.startsWith('/processos')) {
        return 'processos';
    }

    if (path.startsWith('/usuarios')) {
        return 'users';
    }

    if (path.startsWith('/dashboard/metricas')) {
        return 'overview';
    }

    if (path.startsWith('/conteudo/artigos')) {
        return 'articles';
    }

    if (path.startsWith('/conteudo/site/equipe')) {
        if (new URLSearchParams(queryString ?? '').get('from') === 'socios') {
            return 'socios';
        }

        return 'equipe';
    }

    if (path.startsWith('/conteudo/site/valores')) {
        return 'valores';
    }

    if (path.startsWith('/conteudo/site/areas')) {
        return 'areas';
    }

    if (path.startsWith('/conteudo/site/avaliacoes')) {
        return 'avaliacoes';
    }

    const match = path.match(/\/conteudo\/site\/([^/]+)\/editar/);

    if (match?.[1] && match[1] in moduleEditTitles) {
        return match[1] as AdminSection;
    }

    if (section === 'leads') {
        return 'leads';
    }

    if (section === 'users') {
        return 'users';
    }

    return 'overview';
}

export function isContentSection(section: AdminSection): boolean {
    return [
        'quem-somos',
        'socios',
        'areas',
        'valores',
        'equipe',
        'avaliacoes',
        'articles',
    ].includes(section);
}
