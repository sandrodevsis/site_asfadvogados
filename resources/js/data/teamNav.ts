import type { PanelIconName } from '@/types/panel';
import { dashboard } from '@/routes';
import { index as processosIndex } from '@/routes/processos';
import type { RouteDefinition } from '@/wayfinder';

export type TeamSection = 'today' | 'cases' | 'clients' | 'team';

export type TeamNavItem = {
    key: TeamSection;
    label: string;
    icon: PanelIconName;
    href: RouteDefinition<'get'>;
    countKey?: string;
};

export type TeamNavGroup = {
    label: string;
    items: TeamNavItem[];
};

export const teamTitles: Record<TeamSection, string> = {
    today: 'Meu dia',
    cases: 'Processos CNJ',
    clients: 'Atendimentos',
    team: 'Time',
};

export const teamNavGroups: TeamNavGroup[] = [
    {
        label: 'MEU TRABALHO',
        items: [
            {
                key: 'today',
                label: 'Meu dia',
                icon: 'overview',
                href: dashboard(),
            },
            {
                key: 'cases',
                label: 'Processos CNJ',
                icon: 'briefcase',
                href: processosIndex(),
                countKey: 'processos',
            },
            {
                key: 'clients',
                label: 'Atendimentos',
                icon: 'mail',
                href: dashboard({ query: { section: 'clients' } }),
                countKey: 'clients',
            },
        ],
    },
    {
        label: 'ESCRITÓRIO',
        items: [
            {
                key: 'team',
                label: 'Time',
                icon: 'team',
                href: dashboard({ query: { section: 'team' } }),
                countKey: 'time',
            },
        ],
    },
];

export const teamNavItems: TeamNavItem[] = teamNavGroups.flatMap(
    (group) => group.items,
);

export function teamSectionFromUrl(url: string): TeamSection {
    const [path, queryString] = url.split('?');
    const section = new URLSearchParams(queryString ?? '').get('section');

    if (path.startsWith('/processos')) {
        return 'cases';
    }

    if (path.startsWith('/settings')) {
        return 'today';
    }

    if (section === 'cases' || section === 'clients' || section === 'team') {
        return section;
    }

    return 'today';
}

export function teamPageTitle(url: string): string {
    const path = url.split('?')[0] ?? url;

    if (path.startsWith('/processos/')) {
        return 'Acompanhar processo';
    }

    if (path.startsWith('/processos')) {
        return 'Processos CNJ';
    }

    if (path.startsWith('/settings/security')) {
        return 'Segurança';
    }

    if (path.startsWith('/settings')) {
        return 'Perfil';
    }

    return teamTitles[teamSectionFromUrl(url)];
}
