<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property string $slug
 * @property string $tag
 * @property string $title
 * @property string $excerpt
 * @property string $body
 * @property int $sort_order
 * @property int $created_by
 * @property Carbon|null $disabled_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read User|null $creator
 */
#[Fillable([
    'slug',
    'tag',
    'title',
    'excerpt',
    'body',
    'sort_order',
    'created_by',
    'disabled_at',
])]
class Article extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'disabled_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->whereNull('disabled_at');
    }

    /**
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderByDesc('id');
    }

    public function isDisabled(): bool
    {
        return $this->disabled_at !== null;
    }

    public function isEnabled(): bool
    {
        return ! $this->isDisabled();
    }

    /**
     * @return list<string>
     */
    public function bodyParagraphs(): array
    {
        return collect(preg_split('/\n\s*\n/', $this->body) ?: [])
            ->map(fn (string $paragraph) => trim($paragraph))
            ->filter()
            ->values()
            ->all();
    }

    public static function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug(Str::limit($title, 80, '')) ?: 'artigo';
        $slug = $base;
        $suffix = 2;

        while (
            static::query()
                ->when($ignoreId, fn (Builder $query) => $query->whereKeyNot($ignoreId))
                ->where('slug', $slug)
                ->exists()
        ) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }

    /**
     * @return array{
     *     id: int,
     *     slug: string,
     *     tag: string,
     *     title: string,
     *     excerpt: string,
     *     body: string,
     *     sort_order: int,
     *     is_enabled: bool,
     *     disabled_at: string|null,
     *     disabled_at_label: string|null,
     *     created_at: string|null,
     *     created_at_label: string|null,
     *     updated_at: string|null,
     *     updated_at_label: string|null,
     *     creator: array{id: int, name: string}|null
     * }
     */
    public function toAdminForm(): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'tag' => $this->tag,
            'title' => $this->title,
            'excerpt' => $this->excerpt,
            'body' => $this->body,
            'sort_order' => $this->sort_order,
            'is_enabled' => $this->isEnabled(),
            'disabled_at' => $this->disabled_at?->toIso8601String(),
            'disabled_at_label' => $this->disabled_at?->locale('pt_BR')->isoFormat('D [de] MMMM [de] YYYY [às] HH:mm'),
            'created_at' => $this->created_at?->toIso8601String(),
            'created_at_label' => $this->created_at?->locale('pt_BR')->isoFormat('D [de] MMMM [de] YYYY [às] HH:mm'),
            'updated_at' => $this->updated_at?->toIso8601String(),
            'updated_at_label' => $this->updated_at?->locale('pt_BR')->isoFormat('D [de] MMMM [de] YYYY [às] HH:mm'),
            'creator' => $this->creator
                ? ['id' => $this->creator->id, 'name' => $this->creator->name]
                : null,
        ];
    }

    /**
     * @return array{
     *     id: int,
     *     slug: string,
     *     tag: string,
     *     title: string,
     *     excerpt: string,
     *     is_enabled: bool,
     *     disabled_at_label: string|null,
     *     created_at_label: string|null,
     *     updated_at_label: string|null,
     *     creator_name: string|null
     * }
     */
    public function toAdminListPayload(): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'tag' => $this->tag,
            'title' => $this->title,
            'excerpt' => $this->excerpt,
            'is_enabled' => $this->isEnabled(),
            'disabled_at_label' => $this->disabled_at?->locale('pt_BR')->diffForHumans(),
            'created_at_label' => $this->created_at?->locale('pt_BR')->diffForHumans() ?? 'agora',
            'updated_at_label' => $this->updated_at?->locale('pt_BR')->diffForHumans() ?? 'agora',
            'creator_name' => $this->creator?->name,
        ];
    }

    /**
     * @return array{slug: string, tag: string, title: string, excerpt: string}
     */
    public function toCardPayload(): array
    {
        return [
            'slug' => $this->slug,
            'tag' => $this->tag,
            'title' => $this->title,
            'excerpt' => $this->excerpt,
        ];
    }

    /**
     * @return array{slug: string, tag: string, title: string, excerpt: string, paragraphs: list<string>}
     */
    public function toPublicPayload(): array
    {
        return [
            ...$this->toCardPayload(),
            'paragraphs' => $this->bodyParagraphs(),
        ];
    }
}
