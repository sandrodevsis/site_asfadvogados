<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $slug
 * @property string $name
 * @property bool $can_manage_users
 * @property bool $is_active
 * @property int $sort_order
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable([
    'slug',
    'name',
    'can_manage_users',
    'is_active',
    'sort_order',
])]
class UserProfile extends Model
{
    public const ADMINISTRADOR = 'administrador';

    public const DESENVOLVEDOR = 'desenvolvedor';

    public const VENDEDOR = 'vendedor';

    public const ADVOGADO = 'advogado';

    public const MARKETING = 'marketing';

    public const GESTOR = 'gestor';

    public const CLIENTE = 'cliente';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'can_manage_users' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * @return HasMany<User, $this>
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * @return list<array{value: int, label: string, slug: string}>
     */
    public static function options(): array
    {
        return static::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name', 'slug'])
            ->map(fn (self $profile) => [
                'value' => $profile->id,
                'label' => $profile->name,
                'slug' => $profile->slug,
            ])
            ->all();
    }

    public static function idBySlug(string $slug): ?int
    {
        return static::query()->where('slug', $slug)->value('id');
    }
}
