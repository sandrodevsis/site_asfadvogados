<?php

namespace App\Models;

use App\Support\SiteAreas;
use App\Support\SitePeople;
use App\Support\SiteReviews;
use App\Support\SiteValues;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $slug
 * @property string $title
 * @property string $eyebrow
 * @property string $heading
 * @property string $section_anchor
 * @property array<string, mixed> $content
 * @property bool $is_published
 * @property int $sort_order
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable([
    'slug',
    'title',
    'eyebrow',
    'heading',
    'section_anchor',
    'content',
    'is_published',
    'sort_order',
])]
class SiteModule extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'content' => 'array',
            'is_published' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    /**
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('title');
    }

    /**
     * @return array{slug: string, title: string, eyebrow: string, heading: string, anchor: string, content: array<string, mixed>}
     */
    public function toHomePayload(): array
    {
        return [
            'slug' => $this->slug,
            'title' => $this->title,
            'eyebrow' => $this->eyebrow,
            'heading' => $this->heading,
            'anchor' => $this->section_anchor,
            'content' => $this->homeContent(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    protected function homeContent(): array
    {
        $content = $this->content ?? [];

        if ($this->slug === 'socios') {
            return [
                ...$content,
                'partners' => SitePeople::partnersForHome(),
            ];
        }

        if ($this->slug === 'equipe') {
            return [
                'photo' => (string) ($content['photo'] ?? ''),
                'members' => SitePeople::teamForHome(),
            ];
        }

        if ($this->slug === 'areas') {
            return SiteAreas::forHome($content);
        }

        if ($this->slug === 'avaliacoes') {
            return SiteReviews::forHome($content);
        }

        if ($this->slug !== 'quem-somos') {
            return $content;
        }

        $stats = is_array($content['stats'] ?? null) ? $content['stats'] : [];
        $paragraphs = is_array($content['paragraphs'] ?? null) ? $content['paragraphs'] : [];

        if ($paragraphs === [] && is_string($content['body'] ?? null)) {
            $paragraphs = collect(preg_split('/\n\s*\n/', $content['body']) ?: [])
                ->map(fn (string $paragraph) => trim($paragraph))
                ->filter()
                ->values()
                ->all();
        }

        if ($stats === []) {
            $stats = [
                [
                    'value' => (string) ($content['stat1Value'] ?? ''),
                    'label' => (string) ($content['stat1Label'] ?? ''),
                ],
                [
                    'value' => (string) ($content['stat2Value'] ?? ''),
                    'label' => (string) ($content['stat2Label'] ?? ''),
                ],
                [
                    'value' => (string) ($content['stat3Value'] ?? ''),
                    'label' => (string) ($content['stat3Label'] ?? ''),
                ],
            ];
        }

        return [
            ...$content,
            'paragraphs' => $paragraphs,
            'stats' => $stats,
        ];
    }

    /**
     * @return array{slug: string, title: string, anchor: string, sort_order: int, is_published: bool, updated_at: string|null, updated_label: string}
     */
    public function toAdminListPayload(): array
    {
        return [
            'slug' => $this->slug,
            'title' => $this->title,
            'anchor' => $this->section_anchor,
            'sort_order' => $this->sort_order,
            'is_published' => $this->is_published,
            'updated_at' => $this->updated_at?->toIso8601String(),
            'updated_label' => $this->updated_at?->locale('pt_BR')->diffForHumans() ?? 'agora',
        ];
    }

    /**
     * @return array{slug: string, title: string, eyebrow: string, heading: string, anchor: string, is_published: bool, content: array<string, mixed>}
     */
    public function toAdminEditPayload(): array
    {
        return [
            'slug' => $this->slug,
            'title' => $this->title,
            'eyebrow' => $this->eyebrow,
            'heading' => $this->heading,
            'anchor' => $this->section_anchor,
            'is_published' => $this->is_published,
            'content' => $this->adminEditContent(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    protected function adminEditContent(): array
    {
        $content = $this->content ?? [];

        if ($this->slug === 'equipe') {
            return [
                'photo' => (string) ($content['photo'] ?? ''),
                'members' => SitePeople::teamForForm(),
            ];
        }

        return $content;
    }

    /**
     * @return array{sort_order: int, modules_count: int}
     */
    public function sectionOrderMeta(): array
    {
        return [
            'sort_order' => $this->sort_order,
            'modules_count' => static::query()->count(),
        ];
    }

    public function moveToSortOrder(int $desiredOrder): void
    {
        $modules = static::query()->ordered()->get();
        $moving = $modules->firstWhere('id', $this->id);

        if (! $moving) {
            return;
        }

        $others = $modules->where('id', '!=', $this->id)->values();
        $desiredOrder = max(1, min($desiredOrder, $others->count() + 1));
        $others->splice($desiredOrder - 1, 0, [$moving]);

        foreach ($others->values() as $index => $module) {
            /** @var self $module */
            $order = $index + 1;

            if ($module->sort_order !== $order) {
                $module->forceFill(['sort_order' => $order])->saveQuietly();
            }
        }

        $this->refresh();
    }

    /**
     * @return array{
     *     slug: string,
     *     anchor: string,
     *     sort_order: int,
     *     modules_count: int,
     *     eyebrow: string,
     *     title: string,
     *     body: string,
     *     stat1Value: string,
     *     stat1Label: string,
     *     stat2Value: string,
     *     stat2Label: string,
     *     stat3Value: string,
     *     stat3Label: string
     * }
     */
    public function toQuemSomosForm(): array
    {
        $content = $this->content ?? [];
        $stats = is_array($content['stats'] ?? null) ? $content['stats'] : [];
        $paragraphs = is_array($content['paragraphs'] ?? null) ? $content['paragraphs'] : [];

        return [
            ...$this->sectionOrderMeta(),
            'slug' => $this->slug,
            'anchor' => $this->section_anchor,
            'eyebrow' => $this->eyebrow,
            'title' => $this->heading,
            'body' => is_string($content['body'] ?? null)
                ? $content['body']
                : implode("\n\n", $paragraphs),
            'stat1Value' => (string) ($content['stat1Value'] ?? $stats[0]['value'] ?? ''),
            'stat1Label' => (string) ($content['stat1Label'] ?? $stats[0]['label'] ?? ''),
            'stat2Value' => (string) ($content['stat2Value'] ?? $stats[1]['value'] ?? ''),
            'stat2Label' => (string) ($content['stat2Label'] ?? $stats[1]['label'] ?? ''),
            'stat3Value' => (string) ($content['stat3Value'] ?? $stats[2]['value'] ?? ''),
            'stat3Label' => (string) ($content['stat3Label'] ?? $stats[2]['label'] ?? ''),
        ];
    }

    /**
     * @param  array{
     *     eyebrow: string,
     *     title: string,
     *     body: string,
     *     stat1Value: string,
     *     stat1Label: string,
     *     stat2Value: string,
     *     stat2Label: string,
     *     stat3Value: string,
     *     stat3Label: string
     * }  $data
     */
    public function fillQuemSomos(array $data): void
    {
        $paragraphs = collect(preg_split('/\n\s*\n/', $data['body']) ?: [])
            ->map(fn (string $paragraph) => trim($paragraph))
            ->filter()
            ->values()
            ->all();

        $this->eyebrow = $data['eyebrow'];
        $this->heading = $data['title'];
        $this->content = [
            'body' => $data['body'],
            'stat1Value' => $data['stat1Value'],
            'stat1Label' => $data['stat1Label'],
            'stat2Value' => $data['stat2Value'],
            'stat2Label' => $data['stat2Label'],
            'stat3Value' => $data['stat3Value'],
            'stat3Label' => $data['stat3Label'],
            'paragraphs' => $paragraphs,
            'stats' => [
                ['value' => $data['stat1Value'], 'label' => $data['stat1Label']],
                ['value' => $data['stat2Value'], 'label' => $data['stat2Label']],
                ['value' => $data['stat3Value'], 'label' => $data['stat3Label']],
            ],
        ];
    }

    /**
     * @return array{
     *     slug: string,
     *     anchor: string,
     *     sort_order: int,
     *     modules_count: int,
     *     eyebrow: string,
     *     title: string,
     *     partners: list<array{id: int, name: string, role: string, bio: string, photo: string, side: string}>
     * }
     */
    public function toSociosForm(): array
    {
        return [
            ...$this->sectionOrderMeta(),
            'slug' => $this->slug,
            'anchor' => $this->section_anchor,
            'eyebrow' => $this->eyebrow,
            'title' => $this->heading,
            'partners' => SitePeople::partnersForForm(),
        ];
    }

    /**
     * @param  array{eyebrow: string, title: string}  $data
     */
    public function fillSocios(array $data): void
    {
        $this->fill([
            'eyebrow' => $data['eyebrow'],
            'heading' => $data['title'],
        ]);
    }

    /**
     * @return array{
     *     slug: string,
     *     anchor: string,
     *     sort_order: int,
     *     modules_count: int,
     *     eyebrow: string,
     *     title: string,
     *     photo: string,
     *     members: list<array{
     *         id: int,
     *         name: string,
     *         role: string,
     *         oab: string,
     *         photo: string,
     *         initials: string,
     *         is_partner: bool,
     *         partner_title: string,
     *         bio: string,
     *         partner_photo: string,
     *         photo_position: 'left'|'right',
     *         partnered_at: string|null
     *     }>
     * }
     */
    public function toEquipeForm(): array
    {
        $content = $this->content ?? [];

        return [
            ...$this->sectionOrderMeta(),
            'slug' => $this->slug,
            'anchor' => $this->section_anchor,
            'eyebrow' => $this->eyebrow,
            'title' => $this->heading,
            'photo' => (string) ($content['photo'] ?? ''),
            'members' => SitePeople::teamForForm(),
        ];
    }

    /**
     * @param  array{eyebrow: string, title: string, photo?: string}  $data
     */
    public function fillEquipe(array $data): void
    {
        $this->fill([
            'eyebrow' => $data['eyebrow'],
            'heading' => $data['title'],
            'content' => [
                'photo' => $data['photo'] ?? (($this->content ?? [])['photo'] ?? ''),
            ],
        ]);
    }

    /**
     * @return array{
     *     slug: string,
     *     anchor: string,
     *     sort_order: int,
     *     modules_count: int,
     *     eyebrow: string,
     *     title: string,
     *     coming_soon: string,
     *     tabs: array<string, array{key: string, label: string, tagline: string, cta: string, area_label: string, items: list<array{id: int, order: int, num: string, title: string, desc: string, is_enabled: bool}>}>
     * }
     */
    public function toAreasForm(): array
    {
        $content = $this->content ?? [];

        return [
            ...$this->sectionOrderMeta(),
            'slug' => $this->slug,
            'anchor' => $this->section_anchor,
            'eyebrow' => $this->eyebrow,
            'title' => $this->heading,
            'coming_soon' => (string) ($content['coming_soon'] ?? ''),
            'tabs' => SiteAreas::forForm($this),
        ];
    }

    /**
     * @param  array{
     *     eyebrow: string,
     *     title: string,
     *     coming_soon?: string|null,
     *     tabs: array<string, array{label: string, tagline: string, cta: string, area_label: string}>
     * }  $data
     */
    public function fillAreas(array $data): void
    {
        $content = $this->content ?? [];
        $content['coming_soon'] = (string) ($data['coming_soon'] ?? '');
        $tabs = is_array($content['tabs'] ?? null) ? $content['tabs'] : [];

        foreach ($data['tabs'] as $key => $tab) {
            if (! isset($tabs[$key]) || ! is_array($tabs[$key])) {
                continue;
            }

            $tabs[$key]['label'] = $tab['label'];
            $tabs[$key]['tagline'] = $tab['tagline'];
            $tabs[$key]['cta'] = $tab['cta'];
            $tabs[$key]['area_label'] = $tab['area_label'];
        }

        $content['tabs'] = $tabs;

        $this->fill([
            'eyebrow' => $data['eyebrow'],
            'heading' => $data['title'],
            'content' => $content,
        ]);
    }

    /**
     * @return array{
     *     slug: string,
     *     anchor: string,
     *     sort_order: int,
     *     modules_count: int,
     *     eyebrow: string,
     *     title: string,
     *     items: list<array{id: int, order: int, num: string, title: string, text: string}>
     * }
     */
    public function toValoresForm(): array
    {
        return [
            ...$this->sectionOrderMeta(),
            'slug' => $this->slug,
            'anchor' => $this->section_anchor,
            'eyebrow' => $this->eyebrow,
            'title' => $this->heading,
            'items' => SiteValues::forForm($this),
        ];
    }

    /**
     * @param  array{eyebrow: string, title: string}  $data
     */
    public function fillValores(array $data): void
    {
        $this->fill([
            'eyebrow' => $data['eyebrow'],
            'heading' => $data['title'],
        ]);
    }

    /**
     * @return array{
     *     slug: string,
     *     anchor: string,
     *     sort_order: int,
     *     modules_count: int,
     *     eyebrow: string,
     *     title: string,
     *     google_label: string,
     *     google_url: string,
     *     reviews: list<array{id: int, order: int, name: string, text: string, stars: int, is_enabled: bool}>
     * }
     */
    public function toAvaliacoesForm(): array
    {
        $content = $this->content ?? [];

        return [
            ...$this->sectionOrderMeta(),
            'slug' => $this->slug,
            'anchor' => $this->section_anchor,
            'eyebrow' => $this->eyebrow,
            'title' => $this->heading,
            'google_label' => (string) ($content['google_label'] ?? ''),
            'google_url' => (string) ($content['google_url'] ?? ''),
            'reviews' => SiteReviews::forForm($this),
        ];
    }

    /**
     * @param  array{eyebrow: string, title: string, google_label?: string|null, google_url?: string|null}  $data
     */
    public function fillAvaliacoes(array $data): void
    {
        $content = $this->content ?? [];
        $content['google_label'] = (string) ($data['google_label'] ?? '');
        $content['google_url'] = (string) ($data['google_url'] ?? '');

        $this->fill([
            'eyebrow' => $data['eyebrow'],
            'heading' => $data['title'],
            'content' => $content,
        ]);
    }
}
