export type SiteStat = {
    value: string;
    label: string;
};

export type SitePartner = {
    name: string;
    role: string;
    bio: string;
    photo: string;
    photo_position: 'left' | 'right';
};

export type SiteAreaItem = {
    num: string;
    title: string;
    desc: string;
};

export type SiteAreaTab = {
    label: string;
    tagline: string;
    cta: string;
    area_label: string;
    items: SiteAreaItem[];
};

export type AreasItemForm = {
    id: number;
    order: number;
    num: string;
    title: string;
    desc: string;
    is_enabled: boolean;
};

export type AreasTabForm = {
    key: string;
    label: string;
    tagline: string;
    cta: string;
    area_label: string;
    items: AreasItemForm[];
};

export type AreasForm = {
    slug: string;
    anchor: string;
    sort_order: number;
    modules_count: number;
    eyebrow: string;
    title: string;
    coming_soon: string;
    tabs: Record<string, AreasTabForm>;
};

export type SiteValue = {
    num: string;
    title: string;
    text: string;
};

export type ValoresItemForm = {
    id: number;
    order: number;
    num: string;
    title: string;
    text: string;
};

export type ValoresForm = {
    slug: string;
    anchor: string;
    sort_order: number;
    modules_count: number;
    eyebrow: string;
    title: string;
    items: ValoresItemForm[];
};

export type SiteTeamMember = {
    id?: number | null;
    name: string;
    role: string;
    oab: string;
    photo: string;
    initials: string;
};

export type SiteReview = {
    name: string;
    text: string;
    stars?: number;
};

export type AvaliacoesItemForm = {
    id: number;
    order: number;
    name: string;
    text: string;
    stars: number;
    is_enabled: boolean;
};

export type AvaliacoesForm = {
    slug: string;
    anchor: string;
    sort_order: number;
    modules_count: number;
    eyebrow: string;
    title: string;
    google_label: string;
    google_url: string;
    reviews: AvaliacoesItemForm[];
};

export type SiteModuleContent = {
    body?: string;
    paragraphs?: string[];
    stats?: SiteStat[];
    stat1Value?: string;
    stat1Label?: string;
    stat2Value?: string;
    stat2Label?: string;
    stat3Value?: string;
    stat3Label?: string;
    partners?: SitePartner[];
    coming_soon?: string;
    tabs?: Record<string, SiteAreaTab>;
    items?: SiteValue[];
    photo?: string;
    members?: SiteTeamMember[];
    google_url?: string;
    google_label?: string;
    reviews?: SiteReview[];
};

export type SiteModuleView = {
    slug: string;
    title: string;
    eyebrow: string;
    heading: string;
    anchor: string;
    is_published?: boolean;
    content: SiteModuleContent;
};

export type SiteModuleListItem = {
    slug: string;
    title: string;
    anchor: string;
    is_published: boolean;
    updated_at: string | null;
    updated_label: string;
};

export type SiteModuleMap = Record<string, SiteModuleView>;

export type QuemSomosForm = {
    slug: string;
    anchor: string;
    sort_order: number;
    modules_count: number;
    eyebrow: string;
    title: string;
    body: string;
    stat1Value: string;
    stat1Label: string;
    stat2Value: string;
    stat2Label: string;
    stat3Value: string;
    stat3Label: string;
};

export type SociosPartnerForm = {
    id: number;
    name: string;
    role: string;
    bio: string;
    photo: string;
    side: 'Foto à esquerda' | 'Foto à direita';
};

export type SociosForm = {
    slug: string;
    anchor: string;
    sort_order: number;
    modules_count: number;
    eyebrow: string;
    title: string;
    partners: SociosPartnerForm[];
};

export type EquipeMemberForm = {
    id: number;
    name: string;
    role: string;
    oab: string;
    photo: string;
    initials: string;
    is_partner: boolean;
    partner_title: string;
    bio: string;
    partner_photo: string;
    photo_position: 'left' | 'right';
    partnered_at: string | null;
};

export type EquipeForm = {
    slug: string;
    anchor: string;
    sort_order: number;
    modules_count: number;
    eyebrow: string;
    title: string;
    photo: string;
    members: EquipeMemberForm[];
};
